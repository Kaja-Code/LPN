<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RentalLand;
use Illuminate\Support\Facades\Log;

class RentalLandController extends Controller
{
    public function index(Request $request)
    {
        $query = RentalLand::latest();

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['available', 'rented'])) {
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

        $rental_lands = $query->paginate(10)->withQueryString();
        return view('admin.rental_lands.rental-lands', compact('rental_lands'));
    }

    public function create()
    {
        return view('admin.rental_lands.add_rental_land');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'rent_price' => 'required|numeric|min:0',
                'advance_amount' => 'nullable|numeric|min:0',
                'rent_years' => 'nullable|integer|min:0',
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
            Log::warning('Rental Land validation failed.', ['errors' => $e->errors()]);
            throw $e;
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            if (!file_exists(public_path('rental_lands'))) {
                mkdir(public_path('rental_lands'), 0755, true);
            }

            foreach (array_slice($request->file('images'), 0, 10) as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('rental_lands'), $filename);
                $imagePaths[] = 'rental_lands/' . $filename;
            }
        }

        try {
            RentalLand::create([
                'title' => $request->title,
                'rent_price' => $request->rent_price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'advance_amount' => $request->advance_amount,
                'rent_years' => $request->rent_years,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
            ]);

            return redirect()->route('admin.rental-lands.index')->with('success', 'Rental Land listing added successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to save rental land to database.', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while saving the rental land listing.']);
        }
    }

    public function show($id)
    {
        $rental_land = RentalLand::findOrFail($id);
        return view('admin.rental_lands.show_rental_land', compact('rental_land'));
    }

    public function edit($id)
    {
        $rental_land = RentalLand::findOrFail($id);
        return view('admin.rental_lands.edit_rental_land', compact('rental_land'));
    }

    public function update(Request $request, $id)
    {
        $rental_land = RentalLand::findOrFail($id);

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'rent_price' => 'required|numeric|min:0',
                'advance_amount' => 'nullable|numeric|min:0',
                'rent_years' => 'nullable|integer|min:0',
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
            if (!file_exists(public_path('rental_lands'))) {
                mkdir(public_path('rental_lands'), 0755, true);
            }

            foreach ($request->file('images') as $file) {
                if (count($imagePaths) >= 10) break;
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('rental_lands'), $filename);
                $imagePaths[] = 'rental_lands/' . $filename;
            }
        }

        try {
            $rental_land->update([
                'title' => $request->title,
                'rent_price' => $request->rent_price,
                'negotiable' => $request->has('negotiable') ? true : false,
                'advance_amount' => $request->advance_amount,
                'rent_years' => $request->rent_years,
                'location_manual' => $request->location_manual,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description,
                'sqft' => $request->sqft,
                'images' => $imagePaths,
            ]);

            return redirect()->route('admin.rental_lands.index')->with('success', 'Rental Land listing updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'An error occurred while updating the rental land listing.']);
        }
    }

    public function updateStatus($id)
    {
        $rental_land = RentalLand::findOrFail($id);
        $rental_land->status = $rental_land->status === 'available' ? 'rented' : 'available';
        $rental_land->save();

        return redirect()->back()->with('success', 'Rental Land status updated successfully!');
    }

    public function toggleDisplay($id)
    {
        $rental_land = RentalLand::findOrFail($id);
        $rental_land->display = !$rental_land->display;
        $rental_land->save();

        return redirect()->back()->with('success', 'Rental Land display visibility updated successfully!');
    }

    public function destroy($id)
    {
        $rental_land = RentalLand::findOrFail($id);

        if ($rental_land->images) {
            foreach ($rental_land->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        $rental_land->delete();
        return redirect()->route('admin.rental_lands.index')->with('success', 'Rental Land listing deleted successfully!');
    }
}
