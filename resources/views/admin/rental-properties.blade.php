@extends('admin.layouts.app')

@section('title', 'Rentals Properties')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Rentals Properties</h2>
            <p class="mt-1 text-sm text-gray-500">Manage all your rental properties here.</p>
        </div>
        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Add Rental
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-3xl mb-4">
            <i class="fa-solid fa-key"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Rentals Management</h3>
        <p class="text-gray-500 max-w-lg">This section will allow you to manage your rental listings. Content coming soon.</p>
    </div>
@endsection
