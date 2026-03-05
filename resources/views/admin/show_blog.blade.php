@extends('admin.layouts.app')

@section('title', 'View Blog')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Blog Details</h2>
            <p class="mt-1 text-sm text-gray-500">View detailed information about the blog post.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $blog->display ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $blog->display ? 'Visible' : 'Hidden' }}
                        </span>
                    </div>

                    <h1 class="text-4xl font-extrabold text-gray-900 mb-6">{{ $blog->title }}</h1>
                    
                    <div class="prose max-w-none text-gray-700 mb-12">
                        {!! nl2br(e($blog->content)) !!}
                    </div>

                    <!-- Dynamic Sections -->
                    @if($blog->sections->count() > 0)
                        <div class="space-y-12 mt-12 pt-12 border-t border-gray-100">
                            @foreach($blog->sections as $section)
                                <div class="section-content">
                                    @if($section->subtitle)
                                        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $section->subtitle }}</h2>
                                    @endif
                                    
                                    @if($section->image)
                                        <div class="my-6 rounded-2xl overflow-hidden border border-gray-200">
                                            <img src="{{ asset($section->image) }}" class="w-full h-auto object-cover">
                                        </div>
                                    @endif
                                    
                                    @if($section->content)
                                        <div class="prose max-w-none text-gray-700">
                                            {!! nl2br(e($section->content)) !!}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar / Images -->
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-images text-indigo-500"></i> Blog Images
                </h3>
                
                @if($blog->images && count($blog->images) > 0)
                    <div class="space-y-4">
                        <!-- Main Image -->
                        <div class="aspect-video rounded-xl overflow-hidden border border-gray-200">
                            <img src="{{ asset($blog->images[0]) }}" class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Gallery -->
                        @if(count($blog->images) > 1)
                            <div class="grid grid-cols-2 gap-3">
                                @foreach(array_slice($blog->images, 1) as $image)
                                    <div class="aspect-square rounded-lg overflow-hidden border border-gray-200">
                                        <img src="{{ asset($image) }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fa-solid fa-image"></i>
                        </div>
                        <p class="text-gray-500">No images attached to this blog.</p>
                    </div>
                @endif
            </div>

            <!-- Meta Details Card -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500"></i> System Details
                </h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between pb-3 border-b border-gray-50">
                        <span class="text-gray-500">Created At</span>
                        <span class="font-medium text-gray-900">{{ $blog->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between pb-3 border-b border-gray-50">
                        <span class="text-gray-500">Updated At</span>
                        <span class="font-medium text-gray-900">{{ $blog->updated_at->format('M d, Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Slug</span>
                        <span class="font-medium text-gray-900 truncate max-w-[150px]" title="{{ $blog->slug }}">{{ $blog->slug }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
