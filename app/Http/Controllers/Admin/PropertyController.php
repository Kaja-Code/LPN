<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Property;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::latest();

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['available', 'sold'])) {
            $query->where('status', $request->status);
        }

        // Location Filter (Northern Province Districts)
        if ($request->filled('location')) {
            $query->where('location_manual', 'like', '%' . $request->location . '%');
        }

        // Search (Title or Type)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('type', 'like', '%' . $searchTerm . '%');
            });
        }

        $properties = $query->paginate(10)->withQueryString();
        return view('admin.properties.properties', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.add_property');
    }

    public function store(Request $request)
    {
        \Log::info('Property upload attempt started.', $request->except('images'));

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'location_manual' => 'required|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'description' => 'nullable|string',
                'beds' => 'nullable|integer',
                'baths' => 'nullable|integer',
                'sqft' => 'nullable|integer',
                'images' => 'required|array|min:1|max:10',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
                'type' => 'required|string',
                'custom_type' => 'required_if:type,other|nullable|string|max:255',
                'negotiable' => 'nullable|boolean',
            ], [
                'images.required' => 'Please upload at least one property image.',
                'images.min' => 'Please upload at least one property image.',
                'images.max' => 'You can upload a maximum of 10 images.',
                'location_manual.required' => 'The location/address field is required.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Property validation failed.', ['errors' => $e->errors()]);
            throw $e;
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            \Log::info('Processing ' . count($files) . ' images.');
            
            // Ensure directory exists
            if (!file_exists(public_path('properties'))) {
                mkdir(public_path('properties'), 0755, true);
                \Log::info('Created missing public/properties directory.');
            }

            foreach (array_slice($files, 0, 10) as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                try {
                    $file->move(public_path('properties'), $filename);
                    $imagePaths[] = 'properties/' . $filename;
                } catch (\Exception $e) {
                    \Log::error('Failed to move uploaded file.', ['error' => $e->getMessage()]);
                }
            }
        }

        try {
            $property = Property::create([
                'title' => $request->title,
                'price' => $request->price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'beds' => $request->beds,
                'baths' => $request->baths,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
                'type' => $request->type === 'other' ? $request->custom_type : $request->type,
            ]);

            \Log::info('Property created successfully.', ['id' => $property->id]);
            return redirect()->route('admin.properties.add')->with('success', 'Property added successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to save property to database.', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while saving the property: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.show_property', compact('property'));
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.edit_property', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        \Log::info('Property update attempt started.', $request->except('images'));

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'location_manual' => 'required|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'description' => 'nullable|string',
                'beds' => 'nullable|integer',
                'baths' => 'nullable|integer',
                'sqft' => 'nullable|integer',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
                'type' => 'required|string',
                'custom_type' => 'required_if:type,other|nullable|string|max:255',
                'existing_images' => 'nullable|array',
                'negotiable' => 'nullable|boolean',
            ], [
                'location_manual.required' => 'The location/address field is required.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Property update validation failed.', ['errors' => $e->errors()]);
            throw $e;
        }

        $existingImages = $request->existing_images ?? [];
        $newImages = $request->file('images') ?? [];
        $totalImageCount = count($existingImages) + count($newImages);

        if ($totalImageCount < 1) {
            return redirect()->back()->withInput()->withErrors(['images' => 'Please provide at least one property image.']);
        }

        if ($totalImageCount > 10) {
            return redirect()->back()->withInput()->withErrors(['images' => 'A total of only 10 images is allowed.']);
        }

        $imagePaths = $existingImages;
        
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            
            if (!file_exists(public_path('properties'))) {
                mkdir(public_path('properties'), 0755, true);
            }

            foreach ($files as $file) {
                if (count($imagePaths) >= 10) break;
                
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                try {
                    $file->move(public_path('properties'), $filename);
                    $imagePaths[] = 'properties/' . $filename;
                } catch (\Exception $e) {
                    \Log::error('Failed to move uploaded file during update.', ['error' => $e->getMessage()]);
                }
            }
        }

        try {
            $property->update([
                'title' => $request->title,
                'price' => $request->price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'beds' => $request->beds,
                'baths' => $request->baths,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
                'type' => $request->type === 'other' ? $request->custom_type : $request->type,
            ]);

            \Log::info('Property updated successfully.', ['id' => $property->id]);
            return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to update property in database.', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while updating the property: ' . $e->getMessage()]);
        }
    }

    public function updateStatus($id)
    {
        $property = Property::findOrFail($id);
        $property->status = $property->status === 'available' ? 'sold' : 'available';
        $property->save();

        return redirect()->back()->with('success', 'Property status updated successfully!');
    }

    public function toggleDisplay($id)
    {
        $property = Property::findOrFail($id);
        $property->display = !$property->display;
        $property->save();

        return redirect()->back()->with('success', 'Property display visibility updated successfully!');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        // Delete associated images
        if ($property->images) {
            foreach ($property->images as $image) {
                $imagePath = public_path($image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }

        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully!');
    }
}
