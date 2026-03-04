@extends('admin.layouts.app')

@section('title', 'Add Rental Property')

@push('styles')
<style>
    #map { height: 400px; width: 100%; border-radius: 0.75rem; }
</style>
@endpush

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Add New Rental Property</h2>
            <p class="mt-1 text-sm text-gray-500">Fill in the details below to list a new rental property.</p>
        </div>
        <a href="{{ route('admin.rental-properties.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-xl"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
        <div class="flex items-center gap-3 mb-2">
            <i class="fa-solid fa-circle-exclamation text-xl"></i>
            <span class="font-bold">Please correct the following errors:</span>
        </div>
        <ul class="list-disc list-inside ml-7 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.rental-properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Basic Information -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-info-circle text-blue-600"></i> Basic Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Property Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" required placeholder="e.g. 3BR House for Rent, City View Apartment" value="{{ old('title') }}"
                                class="w-full px-4 py-3 border @error('title') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Property Type <span class="text-red-500">*</span></label>
                            <select name="type" id="propertyTypeSelect" required onchange="toggleCustomType(this.value)"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                <option value="House" {{ old('type') == 'House' ? 'selected' : '' }}>House</option>
                                <option value="Apartment" {{ old('type') == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="Villa" {{ old('type') == 'Villa' ? 'selected' : '' }}>Villa</option>
                                <option value="Room" {{ old('type') == 'Room' ? 'selected' : '' }}>Room</option>
                                <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div id="customTypeContainer" style="display: {{ old('type') == 'other' ? 'block' : 'none' }}">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Specify Property Type</label>
                            <input type="text" name="custom_type" id="customTypeInput" placeholder="e.g. Studio, Penthouse" value="{{ old('custom_type') }}"
                                class="w-full px-4 py-3 border @error('custom_type') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            @error('custom_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="4" placeholder="Describe the property features, amenities, and nearby locations..."
                                class="w-full px-4 py-3 border @error('description') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none">{{ old('description') }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Rental Pricing -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-green-600"></i> Rental Pricing
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Rent Price / Month <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rs.</span>
                                <input type="number" name="rent_price" required min="0" step="0.01" placeholder="0.00" value="{{ old('rent_price') }}"
                                    class="w-full pl-12 pr-4 py-3 border @error('rent_price') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            @error('rent_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            <div class="mt-4 flex items-center justify-between bg-gray-50 px-4 py-3 rounded-xl border border-gray-200">
                                <span class="text-sm font-semibold text-gray-700">Price is Negotiable</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="negotiable" value="1" {{ old('negotiable') ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Advance Amount</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rs.</span>
                                <input type="number" name="advance_amount" min="0" step="0.01" placeholder="0.00" value="{{ old('advance_amount') }}"
                                    class="w-full pl-12 pr-4 py-3 border @error('advance_amount') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            @error('advance_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Rent Years</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-calendar"></i></span>
                                <input type="number" name="rent_years" min="1" placeholder="e.g. 1, 2" value="{{ old('rent_years') }}"
                                    class="w-full pl-10 pr-4 py-3 border @error('rent_years') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            @error('rent_years') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-purple-600"></i> Property Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-bed"></i></span>
                                <input type="number" name="beds" placeholder="0" value="{{ old('beds') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-bath"></i></span>
                                <input type="number" name="baths" placeholder="0" value="{{ old('baths') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Area (sqft)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-ruler-combined"></i></span>
                                <input type="number" name="sqft" placeholder="0" value="{{ old('sqft') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-red-600"></i> Location
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Manual Address / City <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-magnifying-glass-location"></i></span>
                                <input type="text" name="location_manual" required placeholder="e.g. Jaffna, Kilinochchi" value="{{ old('location_manual') }}"
                                    class="w-full pl-10 pr-4 py-3 border @error('location_manual') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                @error('location_manual') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="relative group">
                            <div id="map" class="border border-gray-300 shadow-inner"></div>
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg text-xs font-bold text-gray-600 shadow-sm border border-gray-200">
                                Click on the map to set coordinates
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Latitude</label>
                                <input type="text" name="latitude" id="lat" readonly
                                    class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Longitude</label>
                                <input type="text" name="longitude" id="lng" readonly
                                    class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Images & Submit -->
            <div class="space-y-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 sticky top-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-images text-orange-500"></i> Property Gallery
                    </h3>

                    <div class="space-y-4">
                        <div class="border-2 border-dashed @error('images') border-red-400 @else border-gray-300 @enderror rounded-2xl p-6 text-center hover:border-blue-400 transition-colors group cursor-pointer"
                             onclick="document.getElementById('imageInput').click()">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl @error('images') text-red-300 @else text-gray-300 @enderror group-hover:text-blue-400 mb-3 transition-colors"></i>
                            <p class="text-sm font-semibold text-gray-600">Click to upload images <span class="text-red-500">*</span></p>
                            <p class="text-xs text-gray-400 mt-1">1 to 10 images (JPEG, PNG, WEBP, max 10MB each)</p>
                            <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden" onchange="previewImages(event)">
                        </div>
                        @error('images') <p class="text-red-500 text-xs text-center mt-1">{{ $message }}</p> @enderror

                        <div id="imagePreviewContainer" class="grid grid-cols-3 gap-3 mt-4"></div>
                    </div>

                    <div class="pt-8 border-t border-gray-100 mt-8 space-y-4">
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Publish Rental Property
                        </button>
                        <button type="reset" class="w-full bg-white border border-gray-300 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all">
                            Discard Draft
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.map_api_key') }}&callback=initMap" async defer></script>
    <script>
        let map, marker;
        function initMap() {
            const defaultPos = { lat: 9.6615, lng: 80.0068 }; // Jaffna
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: defaultPos,
                styles: [
                    { "featureType": "poi", "stylers": [{ "visibility": "off" }] },
                    { "featureType": "transit", "stylers": [{ "visibility": "off" }] }
                ]
            });
            map.addListener('click', (e) => { placeMarker(e.latLng); });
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
            const files = event.target.files;
            if (files.length > 10) {
                alert('You can only upload a maximum of 10 images.');
                event.target.value = '';
                return;
            }
            for (let i = 0; i < files.length; i++) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative aspect-square rounded-lg overflow-hidden border border-gray-200 shadow-sm';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    container.appendChild(div);
                }
                reader.readAsDataURL(files[i]);
            }
        }

        function toggleCustomType(value) {
            const container = document.getElementById('customTypeContainer');
            const input = document.getElementById('customTypeInput');
            if (value === 'other') {
                container.style.display = 'block';
                input.setAttribute('required', 'required');
            } else {
                container.style.display = 'none';
                input.removeAttribute('required');
            }
        }
    </script>
@endsection
