@extends('admin.layouts.app')

@section('title', 'Rental Land Details')

@push('styles')
<style>
    #map { height: 400px; width: 100%; border-radius: 1.5rem; overflow: hidden; border: 1px solid #e5e7eb; }
    .gallery-container { border-radius: 1.5rem; overflow: hidden; }
    .main-image { aspect-ratio: 16/9; width: 100%; object-fit: cover; }
    .thumbnail { aspect-ratio: 1; object-fit: cover; cursor: pointer; transition: all 0.2s; border: 2px solid transparent; }
    .thumbnail:hover { opacity: 0.8; }
    .thumbnail.active { border-color: #3b82f6; }
</style>
@endpush

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2 text-sm font-medium text-gray-500">
                <a href="{{ route('admin.rental-lands.index') }}" class="hover:text-blue-600 transition-colors">Rental Lands</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-gray-900">Details</span>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $rental_land->title }}</h2>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.rental-lands.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-300 transition-all flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('admin.rental-lands.edit', $rental_land->id) }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <form action="{{ route('admin.rental-lands.delete', $rental_land->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this rental land listing?');">
                @csrf
                <button type="submit" class="bg-white border border-red-200 text-red-600 px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-red-50 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Left Side: Image Gallery & Description -->
        <div class="xl:col-span-2 space-y-8">
            <!-- Image Gallery -->
            <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 gallery-container">
                <div class="relative group">
                    @if($rental_land->images && count($rental_land->images) > 0)
                        <img id="mainImage" src="{{ asset($rental_land->images[0]) }}" class="main-image rounded-2xl shadow-inner bg-gray-50" alt="Main Land Image">
                        <div class="absolute bottom-4 right-4 bg-black/60 backdrop-blur text-white px-4 py-1.5 rounded-full text-xs font-bold">
                            <i class="fa-solid fa-camera mr-1"></i> <span id="imageCounter">1</span> / {{ count($rental_land->images) }}
                        </div>
                    @else
                        <div class="main-image bg-gray-50 rounded-2xl flex flex-col items-center justify-center text-gray-300">
                            <i class="fa-solid fa-image text-6xl mb-4"></i>
                            <p class="font-medium">No images available</p>
                        </div>
                    @endif
                </div>

                @if($rental_land->images && count($rental_land->images) > 1)
                    <div class="grid grid-cols-5 md:grid-cols-8 gap-3 mt-4">
                        @foreach($rental_land->images as $index => $image)
                            <div class="rounded-xl overflow-hidden shadow-sm">
                                <img src="{{ asset($image) }}" 
                                     class="thumbnail w-full h-full {{ $index === 0 ? 'active' : '' }}" 
                                     onclick="changeMainImage(this, '{{ asset($image) }}', {{ $index + 1 }})"
                                     alt="Land thumbnail">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Description -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-align-left text-blue-600"></i> Description
                </h3>
                <div class="prose prose-blue max-w-none text-gray-600 leading-relaxed">
                    {!! nl2br(e($rental_land->description)) !!}
                </div>
            </div>

            <!-- Features (Tailored for Land) -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-sparkles text-yellow-500"></i> Key Highlights
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-4 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-ruler-combined"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Land Area</p>
                            <p class="text-lg font-extrabold text-gray-900">{{ number_format($rental_land->sqft ?? 0) }} sqft</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-map"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Type</p>
                            <p class="text-lg font-extrabold text-gray-900">Rental Land</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-calendar"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Rent Years</p>
                            <p class="text-lg font-extrabold text-gray-900">{{ $rental_land->rent_years ?? '-' }} Years</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Pricing, Info & Location -->
        <div class="space-y-8">
            <!-- Price Card -->
            <div class="bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-100 text-white relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <p class="text-blue-100 font-bold uppercase tracking-widest text-xs mb-1">Monthly Rent</p>
                <h3 class="text-4xl font-black mb-6">Rs. {{ number_format($rental_land->rent_price) }}</h3>
                @if($rental_land->negotiable)
                    <p class="text-blue-50 font-bold tracking-tight mb-4 -mt-4 bg-white/20 inline-block px-3 py-1 rounded-full text-sm">
                        <i class="fa-solid fa-handshake mr-1"></i> Price is Negotiable
                    </p>
                @endif
                @if($rental_land->advance_amount)
                    <p class="text-blue-100 text-sm mb-4"><i class="fa-solid fa-money-bill-wave"></i> Advance: Rs. {{ number_format($rental_land->advance_amount) }}</p>
                @endif
                <div class="flex flex-wrap gap-2 mt-4">
                    <div class="flex items-center gap-2 bg-white/10 backdrop-blur w-fit px-4 py-1.5 rounded-full text-sm font-bold border border-white/20">
                        <span class="w-2 h-2 rounded-full {{ $rental_land->status === 'available' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                        {{ ucfirst($rental_land->status) }}
                    </div>
                </div>
            </div>

            <!-- Location Details -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-red-600"></i> Location Details
                </h3>
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Manual Address</p>
                        <div class="flex items-start gap-3 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <i class="fa-solid fa-map-location-dot text-gray-400 mt-1"></i>
                            <p class="text-gray-900 font-medium leading-relaxed">{{ $rental_land->location_manual }}</p>
                        </div>
                    </div>

                    @if($rental_land->latitude && $rental_land->longitude)
                        <div id="map"></div>
                        <div class="flex gap-4">
                            <div class="flex-1 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Latitude</p>
                                <p class="text-sm font-bold text-gray-700">{{ $rental_land->latitude }}</p>
                            </div>
                            <div class="flex-1 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Longitude</p>
                                <p class="text-sm font-bold text-gray-700">{{ $rental_land->longitude }}</p>
                            </div>
                        </div>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $rental_land->latitude }},{{ $rental_land->longitude }}" target="_blank"
                           class="w-full bg-gray-900 text-white py-3 rounded-xl font-bold text-sm hover:bg-black transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-up-right-from-square"></i> Open in Google Maps
                        </a>
                    @else
                        <div class="bg-red-50 p-4 rounded-2xl border border-red-100 text-red-600 text-center text-sm">
                            <i class="fa-solid fa-location-slash text-2xl mb-2 block"></i>
                            Map coordinates not set for this land.
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Metadata Cards -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-gray-400"></i> Internal Metadata
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-50">
                        <span class="text-gray-500 text-sm">Land ID</span>
                        <span class="text-gray-900 font-bold">#{{ str_pad($rental_land->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-50">
                        <span class="text-gray-500 text-sm">Created At</span>
                        <span class="text-gray-900 font-bold">{{ $rental_land->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-gray-500 text-sm">Last Updated</span>
                        <span class="text-gray-900 font-bold">{{ $rental_land->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Maps API -->
    @if($rental_land->latitude && $rental_land->longitude)
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.map_api_key') }}" async defer></script>
    @endif

    <script>
        @if($rental_land->latitude && $rental_land->longitude)
        function initMap() {
            const pos = { lat: {{ $rental_land->latitude }}, lng: {{ $rental_land->longitude }} };
            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: 15,
                center: pos,
                styles: [
                    { "featureType": "poi", "stylers": [{ "visibility": "off" }] },
                    { "featureType": "transit", "stylers": [{ "visibility": "off" }] }
                ],
                disableDefaultUI: true,
                zoomControl: true
            });
            new google.maps.Marker({
                position: pos,
                map: map,
                animation: google.maps.Animation.DROP
            });
        }
        window.onload = initMap;
        @endif

        function changeMainImage(thumb, src, index) {
            document.getElementById('mainImage').src = src;
            document.getElementById('imageCounter').innerText = index;
            
            // Update active state
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
        }
    </script>
@endsection
