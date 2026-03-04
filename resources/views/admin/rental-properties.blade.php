@extends('admin.layouts.app')

@section('title', 'Rental Properties')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Rental Properties</h2>
            <p class="mt-1 text-sm text-gray-500">Manage all your rental property listings here.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.rental-properties.add') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Add Rental Property
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-xl"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="mb-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('admin.rental-properties.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- Search Bar -->
            <div class="md:col-span-5">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Search Property</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Search by title or type..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="md:col-span-3">
                <label for="statusFilter" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" id="statusFilter" onchange="this.form.submit()"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                </select>
            </div>

            <!-- Location Filter -->
            <div class="md:col-span-3">
                <label for="locationFilter" class="block text-sm font-semibold text-gray-700 mb-2">Location (North)</label>
                <select name="location" id="locationFilter" onchange="this.form.submit()"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <option value="">All Locations</option>
                    <option value="Jaffna" {{ request('location') == 'Jaffna' ? 'selected' : '' }}>Jaffna</option>
                    <option value="Kilinochchi" {{ request('location') == 'Kilinochchi' ? 'selected' : '' }}>Kilinochchi</option>
                    <option value="Vavuniya" {{ request('location') == 'Vavuniya' ? 'selected' : '' }}>Vavuniya</option>
                    <option value="Mullaithivu" {{ request('location') == 'Mullaithivu' ? 'selected' : '' }}>Mullaithivu</option>
                    <option value="Mannar" {{ request('location') == 'Mannar' ? 'selected' : '' }}>Mannar</option>
                </select>
            </div>

            <!-- Reset Button -->
            <div class="md:col-span-1 flex justify-end">
                @if(request()->anyFilled(['search', 'status', 'location']))
                    <a href="{{ route('admin.rental-properties.index') }}"
                       class="p-2.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors border border-red-100"
                       title="Clear All Filters">
                        <i class="fa-solid fa-filter-circle-xmark text-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Rent / Month</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Advance</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Years</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Display</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rentalProperties as $property)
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
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-orange-50 text-orange-600">
                                    {{ ucfirst($property->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">Rs. {{ number_format($property->rent_price, 2) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700">
                                    {{ $property->advance_amount ? 'Rs. ' . number_format($property->advance_amount, 2) : '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700">
                                    {{ $property->rent_years ? $property->rent_years . ' yr' . ($property->rent_years > 1 ? 's' : '') : '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full {{ $property->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($property->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full {{ !$property->display ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ !$property->display ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.rental-properties.status', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to change the status?');">
                                        @csrf
                                        <button type="submit" class="p-2 {{ $property->status === 'available' ? 'text-red-600 hover:bg-red-50' : 'text-green-600 hover:bg-green-50' }} rounded-lg transition-colors" title="Mark as {{ $property->status === 'available' ? 'Rented' : 'Available' }}">
                                            <i class="fa-solid {{ $property->status === 'available' ? 'fa-key' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.rental-properties.display', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to {{ $property->display ? 'show' : 'hide' }} this property?');">
                                        @csrf
                                        <button type="submit" class="p-2 {{ $property->display ? 'text-blue-600 hover:bg-blue-50' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors" title="{{ $property->display ? 'Show' : 'Hide' }}">
                                            <i class="fa-solid {{ $property->display ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.rental-properties.show', $property->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View Details">
                                        <i class="fa-solid fa-up-right-from-square"></i>
                                    </a>
                                    <a href="{{ route('admin.rental-properties.edit', $property->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <form action="{{ route('admin.rental-properties.delete', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this rental property? This cannot be undone.');">
                                        @csrf
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center text-2xl mb-4">
                                        <i class="fa-solid fa-key"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900">No rental properties found</h4>
                                    <p class="text-gray-500 mb-6">Start by adding your first rental property listing.</p>
                                    <a href="{{ route('admin.rental-properties.add') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        Add Rental Property
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rentalProperties->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $rentalProperties->links() }}
            </div>
        @endif
    </div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search');
        let debounceTimer;

        if (searchInput) {
            if (searchInput.value.length > 0) {
                searchInput.focus();
                searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    this.form.submit();
                }, 700);
            });
        }
    });
</script>
@endpush
@endsection
