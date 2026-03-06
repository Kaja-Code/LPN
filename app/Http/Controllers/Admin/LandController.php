<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Land;
use Illuminate\Support\Facades\Log;

class LandController extends Controller
{
    public function index(Request $request)
    {
        $query = Land::latest();

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['available', 'sold'])) {
            $query->where('status', $request->status);
        }

        // Location Filter
        if ($request->filled('location')) {
            $query->where('location_manual', 'like', '%' . $request->location . '%');
        }

        // Search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where('title', 'like', '%' . $searchTerm . '%');
        }

        $lands = $query->paginate(10)->withQueryString();
        return view('admin.lands.lands', compact('lands'));
    }

    public function create()
    {
        return view('admin.lands.add_land');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'location_manual' => 'required|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'description' => 'nullable|string',
                'sqft' => 'nullable|integer',
                'images' => 'required|array|min:1|max:10',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
                'negotiable' => 'nullable|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Land validation failed.', ['errors' => $e->errors()]);
            throw $e;
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            if (!file_exists(public_path('lands'))) {
                mkdir(public_path('lands'), 0755, true);
            }

            foreach (array_slice($request->file('images'), 0, 10) as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('lands'), $filename);
                $imagePaths[] = 'lands/' . $filename;
            }
        }

        try {
            Land::create([
                'title' => $request->title,
                'price' => $request->price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
            ]);

            return redirect()->route('admin.lands.index')->with('success', 'Land listing added successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to save land to database.', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while saving the land listing.']);
        }
    }

    public function show($id)
    {
        $land = Land::findOrFail($id);
        return view('admin.lands.show_land', compact('land'));
    }

    public function edit($id)
    {
        $land = Land::findOrFail($id);
        return view('admin.lands.edit_land', compact('land'));
    }

    public function update(Request $request, $id)
    {
        $land = Land::findOrFail($id);

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'location_manual' => 'required|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'description' => 'nullable|string',
                'sqft' => 'nullable|integer',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
                'existing_images' => 'nullable|array',
                'negotiable' => 'nullable|boolean',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        }

        $imagePaths = $request->existing_images ?? [];
        if ($request->hasFile('images')) {
            if (!file_exists(public_path('lands'))) {
                mkdir(public_path('lands'), 0755, true);
            }

            foreach ($request->file('images') as $file) {
                if (count($imagePaths) >= 10) break;
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('lands'), $filename);
                $imagePaths[] = 'lands/' . $filename;
            }
        }

        try {
            $land->update([
                'title' => $request->title,
                'price' => $request->price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
            ]);

            return redirect()->route('admin.lands.index')->with('success', 'Land listing updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while updating the land listing.']);
        }
    }

    public function updateStatus($id)
    {
        $land = Land::findOrFail($id);
        $land->status = $land->status === 'available' ? 'sold' : 'available';
        $land->save();

        return redirect()->back()->with('success', 'Land status updated successfully!');
    }

    public function toggleDisplay($id)
    {
        $land = Land::findOrFail($id);
        $land->display = !$land->display;
        $land->save();

        return redirect()->back()->with('success', 'Land display visibility updated successfully!');
    }

    public function destroy($id)
    {
        $land = Land::findOrFail($id);

        if ($land->images) {
            foreach ($land->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        $land->delete();
        return redirect()->route('admin.lands.index')->with('success', 'Land listing deleted successfully!');
    }
}
