@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Overview</h2>
            <p class="mt-1 text-sm text-gray-500">Welcome back! Here's what's happening today.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.properties.add') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Add Sales Prop.
            </a>
            <a href="{{ route('admin.rental-properties.add') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors shadow-sm flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> Add Rental Prop.
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <a href="{{ route('admin.properties.index') }}" class="block p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-building"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Sales Properties</h3>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($salesProperties) }}</p>
        </a>

        <a href="{{ route('admin.lands.index') }}" class="block p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-map"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Sales Lands</h3>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($salesLands) }}</p>
        </a>

        <a href="{{ route('admin.rental-properties.index') }}" class="block p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-key"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Rental Properties</h3>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($rentalProperties) }}</p>
        </a>

        <a href="{{ route('admin.rental-lands.index') }}" class="block p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Rental Lands</h3>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($rentalLands) }}</p>
        </a>

        <a href="{{ route('admin.constructions.index') }}" class="block p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-helmet-safety"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Sales Constructions</h3>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($constructions) }}</p>
        </a>
    </div>

    <!-- Quick Actions Section -->
    <h3 class="text-xl font-bold text-gray-900 mb-4 tracking-tight">Quick Actions</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <a href="{{ route('admin.properties.add') }}" class="flex items-center p-4 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition-all group">
            <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                <i class="fa-solid fa-building text-sm"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-700">Add Sales Prop.</span>
        </a>
        
        <a href="{{ route('admin.lands.add') }}" class="flex items-center p-4 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-green-200 transition-all group">
            <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-100 group-hover:text-green-600 transition-colors">
                <i class="fa-solid fa-map text-sm"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-green-700">Add Sales Land</span>
        </a>

        <a href="{{ route('admin.rental-properties.add') }}" class="flex items-center p-4 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-indigo-200 transition-all group">
            <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-lg flex items-center justify-center mr-3 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                <i class="fa-solid fa-key text-sm"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-indigo-700">Add Rental Prop.</span>
        </a>

        <a href="{{ route('admin.rental-lands.add') }}" class="flex items-center p-4 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-teal-200 transition-all group">
            <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-lg flex items-center justify-center mr-3 group-hover:bg-teal-100 group-hover:text-teal-600 transition-colors">
                <i class="fa-solid fa-layer-group text-sm"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-teal-700">Add Rental Land</span>
        </a>

        <a href="{{ route('admin.constructions.add') }}" class="flex items-center p-4 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-orange-200 transition-all group">
            <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-lg flex items-center justify-center mr-3 group-hover:bg-orange-100 group-hover:text-orange-600 transition-colors">
                <i class="fa-solid fa-helmet-safety text-sm"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-orange-700">Add Construction</span>
        </a>
    </div>

    <!-- Welcome Banner / Tip Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-lg p-8 flex border-0 text-white items-center relative overflow-hidden">
        <div class="absolute right-0 top-0 opacity-10">
            <i class="fa-solid fa-chart-line text-[200px] -mt-10 -mr-10"></i>
        </div>
        <div class="relative z-10 max-w-2xl">
            <h3 class="text-2xl font-bold mb-2">Everything in one place</h3>
            <p class="text-blue-100 font-medium leading-relaxed">
                Your entire real estate portfolio separated into <b>Sales</b> and <b>Rentals</b> is now fully updated and integrated. Navigate through the sidebar or using the quick action cards above to manage the respective categories.
            </p>
        </div>
    </div>
@endsection