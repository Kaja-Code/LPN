@extends('admin.layouts.app')

@section('title', 'Edit Rental Land')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edit Rental Land Listing</h2>
            <p class="mt-1 text-sm text-gray-500">Update the details for "{{ $rental_land->title }}".</p>
        </div>
        <a href="{{ route('admin.rental-lands.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
        </a>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.rental-lands.update', $rental_land->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-info-circle text-blue-600"></i> Basic Information
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                            <input type="text" name="title" required value="{{ old('title', $rental_land->title) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Monthly Rent (LKR)</label>
                                <input type="number" name="rent_price" required min="0" value="{{ old('rent_price', $rental_land->rent_price) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                <div class="mt-4 flex items-center justify-between bg-gray-50 px-4 py-3 rounded-xl border border-gray-200">
                                    <span class="text-sm font-semibold text-gray-700">Price is Negotiable</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="negotiable" value="1" {{ old('negotiable', $rental_land->negotiable) ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Advance Amount (LKR)</label>
                                <input type="number" name="advance_amount" min="0" value="{{ old('advance_amount', $rental_land->advance_amount) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Rent Years</label>
                                <input type="number" name="rent_years" min="1" value="{{ old('rent_years', $rental_land->rent_years) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Area (sqft)</label>
                                <input type="number" name="sqft" value="{{ old('sqft', $rental_land->sqft) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none">{{ old('description', $rental_land->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-red-600"></i> Location
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Manual Address / City</label>
                            <input type="text" name="location_manual" required value="{{ old('location_manual', $rental_land->location_manual) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        <div id="map" class="h-80 border border-gray-300 rounded-xl shadow-inner"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="hidden" name="latitude" id="lat" value="{{ $rental_land->latitude }}">
                            <input type="hidden" name="longitude" id="lng" value="{{ $rental_land->longitude }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-images text-orange-500"></i> Land Gallery
                    </h3>
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            @if($rental_land->images)
                                @foreach($rental_land->images as $image)
                                    <div class="relative aspect-square rounded-lg overflow-hidden border border-gray-200 group">
                                        <img src="{{ asset($image) }}" class="w-full h-full object-cover">
                                        <input type="hidden" name="existing_images[]" value="{{ $image }}">
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute top-1 right-1 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <i class="fa-solid fa-xmark text-xs"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-400 cursor-pointer" onclick="document.getElementById('imageInput').click()">
                            <i class="fa-solid fa-plus text-4xl text-gray-300 mb-3"></i>
                            <p class="text-sm font-semibold text-gray-600">Add More Images</p>
                            <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden" onchange="previewImages(event)">
                        </div>
                        <div id="imagePreviewContainer" class="grid grid-cols-3 gap-3"></div>
                    </div>
                    <div class="pt-8 border-t border-gray-100 mt-8 space-y-4">
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                            Update Rental Land Listing
                        </button>
                        <a href="{{ route('admin.rental-lands.index') }}" class="w-full bg-white border border-gray-300 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all flex items-center justify-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.map_api_key') }}&callback=initMap" async defer></script>
    <script>
        let map, marker;
        function initMap() {
            const pos = { 
                lat: parseFloat('{{ $rental_land->latitude ?? 9.6615 }}'), 
                lng: parseFloat('{{ $rental_land->longitude ?? 80.0068 }}') 
            };
            map = new google.maps.Map(document.getElementById('map'), { zoom: 12, center: pos });
            placeMarker(new google.maps.LatLng(pos.lat, pos.lng));
            map.addListener('click', (e) => placeMarker(e.latLng));
        }
        function placeMarker(location) {
            if (marker) marker.setMap(null);
            marker = new google.maps.Marker({ position: location, map: map, animation: google.maps.Animation.DROP });
            document.getElementById('lat').value = location.lat();
            document.getElementById('lng').value = location.lng();
        }
        function previewImages(event) {
            const container = document.getElementById('imagePreviewContainer');
            container.innerHTML = '';
            for (let i = 0; i < event.target.files.length; i++) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = 'aspect-square rounded-lg overflow-hidden border border-gray-200';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    container.appendChild(div);
                }
                reader.readAsDataURL(event.target.files[i]);
            }
        }
    </script>
@endsection
