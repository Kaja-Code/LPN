@extends('admin.layouts.app')

@section('title', 'Properties')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Properties</h2>
            <p class="mt-1 text-sm text-gray-500">Manage all your properties here.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.properties.add') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Add Property
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($properties as $property)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        @if($property->images && count($property->images) > 0)
                                            <img src="{{ asset($property->images[0]) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $property->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $property->location_manual }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full 
                                    {{ $property->type == 'property' ? 'bg-blue-50 text-blue-600' : '' }}
                                    {{ $property->type == 'land' ? 'bg-green-50 text-green-600' : '' }}
                                    {{ $property->type == 'rental' ? 'bg-orange-50 text-orange-600' : '' }}">
                                    {{ ucfirst($property->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">Rs. {{ number_format($property->price, 2) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex gap-4 text-xs text-gray-500">
                                    <span title="Bedrooms"><i class="fa-solid fa-bed mr-1"></i> {{ $property->beds ?? 0 }}</span>
                                    <span title="Bathrooms"><i class="fa-solid fa-bath mr-1"></i> {{ $property->baths ?? 0 }}</span>
                                    <span title="Area"><i class="fa-solid fa-ruler-combined mr-1"></i> {{ $property->sqft ?? 0 }} sqft</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center text-2xl mb-4">
                                        <i class="fa-solid fa-building-circle-exclamation"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900">No properties found</h4>
                                    <p class="text-gray-500 mb-6">Start by adding your first property listing.</p>
                                    <a href="{{ route('admin.properties.add') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Add Property
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($properties->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $properties->links() }}
            </div>
        @endif
    </div>
@endsection
