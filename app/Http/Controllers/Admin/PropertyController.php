<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Property;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(10);
        return view('admin.properties', compact('properties'));
    }

    public function create()
    {
        return view('admin.add_property');
    }

    public function store(Request $request)
    {
        \Log::info('Property upload attempt started.', $request->except('images'));

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric',
                'location_manual' => 'nullable|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'description' => 'nullable|string',
                'beds' => 'nullable|integer',
                'baths' => 'nullable|integer',
                'sqft' => 'nullable|integer',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'type' => 'required|in:property,land,rental',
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
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'beds' => $request->beds,
                'baths' => $request->baths,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
                'type' => $request->type,
            ]);

            \Log::info('Property created successfully.', ['id' => $property->id]);
            return redirect()->route('admin.properties.add')->with('success', 'Property added successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to save property to database.', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while saving the property: ' . $e->getMessage()]);
        }
    }
}
