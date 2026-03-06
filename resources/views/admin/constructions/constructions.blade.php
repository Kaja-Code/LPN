@extends('admin.layouts.app')

@section('title', 'Sales Construction')

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Sales Construction</h2>
            <p class="mt-1 text-sm text-gray-500">Manage your construction projects and developments.</p>
        </div>
        <a href="{{ route('admin.constructions.add') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2 w-fit">
            <i class="fa-solid fa-plus"></i> Add New Project
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('admin.constructions.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" placeholder="Search projects..." value="{{ request('search') }}"
                    class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm">
            </div>
            <div class="relative">
                <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="location" placeholder="Location..." value="{{ request('location') }}"
                    class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm">
            </div>
            <div class="relative">
                <select name="status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm appearance-none">
                    <option value="">All Statuses</option>
                    <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>Planning</option>
                    <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
            </div>
            <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-black transition-all">
                Apply Filters
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Project Info</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Visibility</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($constructions as $project)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden shadow-sm flex-shrink-0 border border-gray-100">
                                        @if($project->images && count($project->images) > 0)
                                            <img src="{{ asset($project->images[0]) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300">
                                                <i class="fa-solid fa-image text-xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $project->title }}</h4>
                                        <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                                            <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot text-[10px]"></i> {{ $project->location_manual }}</span>
                                            @if($project->sqft)
                                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                                <span class="flex items-center gap-1"><i class="fa-solid fa-ruler-combined text-[10px]"></i> {{ number_format($project->sqft) }} sqft</span>
                                            @endif
                                        </div>
                                        <p class="text-blue-600 font-bold mt-1">Rs. {{ number_format($project->price) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                                        {{ $project->status === 'completed' ? 'bg-green-100 text-green-700' : ($project->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                        {{ $project->status }}
                                    </span>
                                    <div class="flex gap-1">
                                        <button onclick="updateStatus({{ $project->id }}, 'planning')" class="w-7 h-7 rounded-lg border {{ $project->status === 'planning' ? 'bg-gray-900 border-gray-900 text-white' : 'border-gray-200 text-gray-400 hover:border-gray-900' }} transition-all flex items-center justify-center text-[10px]" title="Planning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>
                                        <button onclick="updateStatus({{ $project->id }}, 'ongoing')" class="w-7 h-7 rounded-lg border {{ $project->status === 'ongoing' ? 'bg-blue-600 border-blue-600 text-white' : 'border-gray-200 text-gray-400 hover:border-blue-600' }} transition-all flex items-center justify-center text-[10px]" title="Ongoing">
                                            <i class="fa-solid fa-hammer"></i>
                                        </button>
                                        <button onclick="updateStatus({{ $project->id }}, 'completed')" class="w-7 h-7 rounded-lg border {{ $project->status === 'completed' ? 'bg-green-600 border-green-600 text-white' : 'border-gray-200 text-gray-400 hover:border-green-600' }} transition-all flex items-center justify-center text-[10px]" title="Completed">
                                            <i class="fa-solid fa-check-double"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <button onclick="toggleDisplay({{ $project->id }}, this)" 
                                    class="w-10 h-10 rounded-xl border transition-all flex items-center justify-center m-auto
                                    {{ !$project->display ? 'bg-blue-50 border-blue-200 text-blue-600' : 'bg-gray-50 border-gray-200 text-gray-400' }}">
                                    <i class="fa-solid {{ !$project->display ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                </button>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.constructions.show', $project->id) }}" class="p-2.5 bg-gray-50 text-gray-600 rounded-xl hover:bg-gray-900 hover:text-white transition-all shadow-sm" title="View Details">
                                        <i class="fa-solid fa-expand text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.constructions.edit', $project->id) }}" class="p-2.5 bg-gray-50 text-gray-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.constructions.delete', $project->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this construction project?')">
                                        @csrf
                                        <button type="submit" class="p-2.5 bg-gray-50 text-gray-400 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Delete">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fa-solid fa-hammer text-3xl text-gray-300"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900">No projects found</h3>
                                    <p class="text-gray-500 text-sm mt-1">Try adjusting your filters or add a new construction project to get started.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($constructions->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $constructions->links() }}
            </div>
        @endif
    </div>

    <script>
        function updateStatus(id, status) {
            fetch(`/admin/sales-construction/status/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            }).then(response => response.json())
            .then(data => {
                if(data.success) window.location.reload();
            });
        }

        function toggleDisplay(id, btn) {
            fetch(`/admin/sales-construction/display/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => response.json())
            .then(data => {
                if(data.success) {
                    const icon = btn.querySelector('i');
                    if(data.display) {
                        btn.classList.remove('bg-blue-50', 'border-blue-200', 'text-blue-600');
                        btn.classList.add('bg-gray-50', 'border-gray-200', 'text-gray-400');
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        btn.classList.remove('bg-gray-50', 'border-gray-200', 'text-gray-400');
                        btn.classList.add('bg-blue-50', 'border-blue-200', 'text-blue-600');
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            });
        }
    </script>
@endsection
