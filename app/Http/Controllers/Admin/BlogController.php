<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('sections')->latest()->paginate(10);
        return view('admin.blogs.blogs', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.add_blog');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'content' => 'nullable|string',
            'sections' => 'nullable|array',
            'sections.*.subtitle' => 'nullable|string|max:255',
            'sections.*.content' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            if (!file_exists(public_path('blogs'))) {
                mkdir(public_path('blogs'), 0755, true);
            }
            foreach (array_slice($request->file('images'), 0, 5) as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('blogs'), $filename);
                $imagePaths[] = 'blogs/' . $filename;
            }
        }

        $blog = Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'images' => $imagePaths,
            'content' => $request->content,
            'display' => true,
        ]);

        if ($request->has('sections')) {
            foreach ($request->sections as $index => $secData) {
                // If the section has no subtitle/content and no image, skip it.
                if (empty($secData['subtitle']) && empty($secData['content']) && !$request->hasFile("sections.$index.image")) {
                    continue;
                }
                
                $secImagePath = null;
                if ($request->hasFile("sections.$index.image")) {
                    $secFile = $request->file("sections.$index.image");
                    $secFilename = time() . '_' . uniqid() . '.' . $secFile->getClientOriginalExtension();
                    
                    if (!file_exists(public_path('blogs/sections'))) {
                        mkdir(public_path('blogs/sections'), 0755, true);
                    }
                    
                    $secFile->move(public_path('blogs/sections'), $secFilename);
                    $secImagePath = 'blogs/sections/' . $secFilename;
                }

                $blog->sections()->create([
                    'subtitle' => $secData['subtitle'] ?? null,
                    'content' => $secData['content'] ?? null,
                    'image' => $secImagePath,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function show($id)
    {
        $blog = Blog::with('sections')->findOrFail($id);
        return view('admin.blogs.show_blog', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::with('sections')->findOrFail($id);
        return view('admin.blogs.edit_blog', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'existing_images' => 'nullable|array',
            'content' => 'nullable|string',
            'display' => 'nullable|boolean',
            'sections' => 'nullable|array',
            'sections.*.subtitle' => 'nullable|string|max:255',
            'sections.*.content' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        $imagePaths = $request->existing_images ?? [];
        if ($request->hasFile('images')) {
            if (!file_exists(public_path('blogs'))) {
                mkdir(public_path('blogs'), 0755, true);
            }
            foreach ($request->file('images') as $file) {
                if (count($imagePaths) >= 5) break;
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('blogs'), $filename);
                $imagePaths[] = 'blogs/' . $filename;
            }
        }

        $blog->update([
            'title' => $request->title,
            'images' => $imagePaths,
            'content' => $request->content,
            'display' => $request->has('display') ? true : false,
        ]);

        // Process Sections
        $existingSectionIds = [];
        if ($request->has('sections')) {
            foreach ($request->sections as $index => $secData) {
                $secImagePath = null;
                $sectionId = $secData['id'] ?? null;
                
                // If it's a new empty section, skip
                if (!$sectionId && empty($secData['subtitle']) && empty($secData['content']) && !$request->hasFile("sections.$index.image")) {
                    continue;
                }

                if ($sectionId) {
                    $section = $blog->sections()->find($sectionId);
                    $secImagePath = $section->image ?? null;
                }

                if ($request->hasFile("sections.$index.image")) {
                    // delete old section image
                    if ($secImagePath && file_exists(public_path($secImagePath))) {
                        @unlink(public_path($secImagePath));
                    }
                    if (!file_exists(public_path('blogs/sections'))) {
                        mkdir(public_path('blogs/sections'), 0755, true);
                    }
                    $secFile = $request->file("sections.$index.image");
                    $secFilename = time() . '_' . uniqid() . '.' . $secFile->getClientOriginalExtension();
                    $secFile->move(public_path('blogs/sections'), $secFilename);
                    $secImagePath = 'blogs/sections/' . $secFilename;
                }

                $sectionRecord = $blog->sections()->updateOrCreate(
                    ['id' => $sectionId],
                    [
                        'subtitle' => $secData['subtitle'] ?? null,
                        'content' => $secData['content'] ?? null,
                        'image' => $secImagePath,
                        'order' => $index,
                    ]
                );
                $existingSectionIds[] = $sectionRecord->id;
            }
        }

        // Delete removed sections and their images
        $sectionsToDelete = $blog->sections()->whereNotIn('id', $existingSectionIds)->get();
        foreach ($sectionsToDelete as $oldSec) {
            if ($oldSec->image && file_exists(public_path($oldSec->image))) {
                @unlink(public_path($oldSec->image));
            }
            $oldSec->delete();
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->images) {
            foreach ($blog->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }
        
        foreach ($blog->sections as $section) {
            if ($section->image && file_exists(public_path($section->image))) {
                @unlink(public_path($section->image));
            }
        }
        
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
    }

    public function toggleDisplay($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->display = !$blog->display;
        $blog->save();
        return redirect()->back()->with('success', 'Blog visibility updated successfully.');
    }
}
