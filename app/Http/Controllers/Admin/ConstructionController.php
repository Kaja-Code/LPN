<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Construction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ConstructionController extends Controller
{
    public function index(Request $request)
    {
        $query = Construction::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('location')) {
            $query->where('location_manual', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $constructions = $query->latest()->paginate(10);
        return view('admin.constructions.constructions', compact('constructions'));
    }

    public function create()
    {
        return view('admin.constructions.add_construction');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'location_manual' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240'
        ]);

        $data = $request->except('images');
        $imagePaths = [];

        if ($request->hasFile('images')) {
            if (!file_exists(public_path('constructions'))) {
                mkdir(public_path('constructions'), 0755, true);
            }

            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('constructions'), $filename);
                $imagePaths[] = 'constructions/' . $filename;
            }
        }

        $data['images'] = $imagePaths;
        Construction::create($data);

        return redirect()->route('admin.constructions.index')->with('success', 'Construction project listed successfully.');
    }

    public function show($id)
    {
        $construction = Construction::findOrFail($id);
        return view('admin.constructions.show_construction', compact('construction'));
    }

    public function edit($id)
    {
        $construction = Construction::findOrFail($id);
        return view('admin.constructions.edit_construction', compact('construction'));
    }

    public function update(Request $request, $id)
    {
        $construction = Construction::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'location_manual' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240'
        ]);

        $data = $request->except(['images', 'existing_images']);
        $imagePaths = $request->input('existing_images', []);

        if ($request->hasFile('images')) {
            if (!file_exists(public_path('constructions'))) {
                mkdir(public_path('constructions'), 0755, true);
            }

            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('constructions'), $filename);
                $imagePaths[] = 'constructions/' . $filename;
            }
        }

        // Clean up removed images
        if ($construction->images) {
            foreach ($construction->images as $oldImage) {
                if (!in_array($oldImage, $imagePaths)) {
                    $fullPath = public_path($oldImage);
                    if (File::exists($fullPath)) {
                        File::delete($fullPath);
                    }
                }
            }
        }

        $data['images'] = $imagePaths;
        $construction->update($data);

        return redirect()->route('admin.constructions.index')->with('success', 'Construction project updated successfully.');
    }

    public function destroy($id)
    {
        $construction = Construction::findOrFail($id);

        if ($construction->images) {
            foreach ($construction->images as $image) {
                $fullPath = public_path($image);
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }

        $construction->delete();
        return redirect()->route('admin.constructions.index')->with('success', 'Construction project deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $construction = Construction::findOrFail($id);
        $construction->status = $request->status;
        $construction->save();

        return response()->json(['success' => true]);
    }

    public function toggleDisplay($id)
    {
        $construction = Construction::findOrFail($id);
        $construction->display = !$construction->display;
        $construction->save();

        return response()->json(['success' => true, 'display' => $construction->display]);
    }
}
