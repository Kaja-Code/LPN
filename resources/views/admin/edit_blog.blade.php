@extends('admin.layouts.app')

@section('title', 'Edit Blog')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edit Blog Post</h2>
            <p class="mt-1 text-sm text-gray-500">Update your blog article content and settings.</p>
        </div>
        <a href="{{ route('admin.blogs.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors shadow-sm">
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

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <!-- Basic Information -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-pen-circle text-blue-600"></i> Post Content
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" required placeholder="Enter blog title" value="{{ old('title', $blog->title) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Intro Content</label>
                            <textarea name="content" rows="6" placeholder="Write your blog intro content here..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">{{ old('content', $blog->content) }}</textarea>
                        </div>

                        <!-- Dynamic Sections -->
                        <div class="pt-8 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                    <i class="fa-solid fa-layer-group text-blue-600"></i> Blog Sections
                                </h3>
                                <button type="button" onclick="addSection()" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-100 transition-all flex items-center gap-2">
                                    <i class="fa-solid fa-plus"></i> Add Section
                                </button>
                            </div>
                            
                            <div id="sectionsContainer" class="space-y-8">
                                @foreach($blog->sections as $index => $section)
                                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 relative section-item" id="section-{{ $index }}">
                                        <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section->id }}">
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute -top-3 -right-3 bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-lg border-2 border-white">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                            <div class="md:col-span-1">
                                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Section Image</label>
                                                <div class="aspect-video bg-white border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 overflow-hidden relative">
                                                    <div class="text-center p-2 {{ $section->image ? 'hidden' : '' }}" id="sec-preview-text-{{ $index }}" onclick="document.getElementById('sec-img-{{ $index }}').click()">
                                                        <i class="fa-solid fa-camera text-gray-300 text-xl mb-1"></i>
                                                        <p class="text-[10px] text-gray-500 font-bold">ADD IMAGE</p>
                                                    </div>
                                                    <img id="sec-preview-img-{{ $index }}" src="{{ $section->image ? asset($section->image) : '' }}" class="absolute inset-0 w-full h-full object-cover {{ $section->image ? '' : 'hidden' }}" onclick="document.getElementById('sec-img-{{ $index }}').click()">
                                                    <button type="button" id="sec-remove-btn-{{ $index }}" onclick="removeSectionImage({{ $index }})" class="absolute top-1 right-1 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-sm border border-white {{ $section->image ? '' : 'hidden' }}">
                                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                                    </button>
                                                    <input type="file" name="sections[{{ $index }}][image]" id="sec-img-{{ $index }}" class="hidden" accept="image/*" onchange="previewSectionImage(this, {{ $index }})">
                                                </div>
                                            </div>
                                            <div class="md:col-span-3 space-y-4">
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Subtitle</label>
                                                    <input type="text" name="sections[{{ $index }}][subtitle]" value="{{ $section->subtitle }}" placeholder="Add a subtitle for this section" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Content</label>
                                                    <textarea name="sections[{{ $index }}][content]" rows="4" placeholder="Write section content..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">{{ $section->content }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Elements -->
            <div class="space-y-8">
                <!-- Image Upload -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-images text-indigo-500"></i> Blog Images
                    </h3>
                    <div class="space-y-4">
                        <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-400 cursor-pointer" onclick="document.getElementById('imageInput').click()">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 mb-3"></i>
                            <p class="text-sm font-semibold text-gray-600">Click to add new images</p>
                            <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden" onchange="previewImages(event)">
                        </div>
                        
                        <div id="imagePreviewContainer" class="grid grid-cols-2 gap-3 mt-4">
                            @if($blog->images)
                                @foreach($blog->images as $index => $image)
                                    <div class="aspect-video rounded-lg overflow-hidden border border-gray-200 relative group" id="existing-image-{{ $index }}">
                                        @if($index === 0)
                                            <div class="absolute top-1 left-1 bg-black bg-opacity-70 text-white text-[10px] px-2 py-0.5 rounded font-bold z-10">Main</div>
                                        @endif
                                        <img src="{{ asset($image) }}" class="w-full h-full object-cover">
                                        <input type="hidden" name="existing_images[]" value="{{ $image }}">
                                        <button type="button" onclick="document.getElementById('existing-image-{{ $index }}').remove()" 
                                            class="absolute top-1 right-1 bg-red-500 text-white p-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity z-10 shadow-sm text-xs border border-red-600">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Visibility & Submit -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-gear text-gray-600"></i> Settings
                    </h3>
                    <div class="flex items-center justify-between bg-gray-50 px-4 py-3 rounded-xl border border-gray-200">
                        <span class="text-sm font-semibold text-gray-700">Display (Visible to Users)</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="display" value="1" {{ old('display', $blog->display) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="pt-6 border-t border-gray-100 mt-4 space-y-4">
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Update Blog
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="w-full bg-white border border-gray-300 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all flex items-center justify-center block text-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        let sectionCount = {{ $blog->sections->count() }};
        let mainImagesFiles = [];

        function addSection() {
            const container = document.getElementById('sectionsContainer');
            const sectionId = sectionCount++;
            
            const sectionHtml = `
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 relative section-item" id="section-${sectionId}">
                    <button type="button" onclick="this.parentElement.remove()" class="absolute -top-3 -right-3 bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-lg border-2 border-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Section Image</label>
                            <div class="aspect-video bg-white border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 overflow-hidden relative">
                                <div class="text-center p-2" id="sec-preview-text-${sectionId}" onclick="document.getElementById('sec-img-${sectionId}').click()">
                                    <i class="fa-solid fa-camera text-gray-300 text-xl mb-1"></i>
                                    <p class="text-[10px] text-gray-500 font-bold">ADD IMAGE</p>
                                </div>
                                <img id="sec-preview-img-${sectionId}" class="absolute inset-0 w-full h-full object-cover hidden" onclick="document.getElementById('sec-img-${sectionId}').click()">
                                <button type="button" id="sec-remove-btn-${sectionId}" onclick="removeSectionImage(${sectionId})" class="absolute top-1 right-1 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-sm border border-white hidden">
                                    <i class="fa-solid fa-xmark text-[10px]"></i>
                                </button>
                                <input type="file" name="sections[${sectionId}][image]" id="sec-img-${sectionId}" class="hidden" accept="image/*" onchange="previewSectionImage(this, ${sectionId})">
                            </div>
                        </div>
                        <div class="md:col-span-3 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Subtitle</label>
                                <input type="text" name="sections[${sectionId}][subtitle]" placeholder="Add a subtitle for this section" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Content</label>
                                <textarea name="sections[${sectionId}][content]" rows="4" placeholder="Write section content..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', sectionHtml);
        }

        function previewSectionImage(input, id) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(`sec-preview-img-${id}`).src = e.target.result;
                    document.getElementById(`sec-preview-img-${id}`).classList.remove('hidden');
                    document.getElementById(`sec-preview-text-${id}`).classList.add('hidden');
                    document.getElementById(`sec-remove-btn-${id}`).classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeSectionImage(id) {
            const input = document.getElementById(`sec-img-${id}`);
            if (input) input.value = ''; // Clear file input if it exists
            
            const img = document.getElementById(`sec-preview-img-${id}`);
            if (img) {
                img.src = '';
                img.classList.add('hidden');
            }
            
            const text = document.getElementById(`sec-preview-text-${id}`);
            if (text) text.classList.remove('hidden');
            
            const btn = document.getElementById(`sec-remove-btn-${id}`);
            if (btn) btn.classList.add('hidden');
        }

        function previewImages(event) {
            const files = Array.from(event.target.files);
            const existingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
            
            if (existingCount + mainImagesFiles.length + files.length > 5) {
                alert("Maximum 5 images allowed for the main gallery.");
                files.splice(5 - (existingCount + mainImagesFiles.length));
            }
            
            mainImagesFiles = [...mainImagesFiles, ...files];
            updateMainImageInput();
            renderNewPreviews();
        }

        function updateMainImageInput() {
            const dt = new DataTransfer();
            mainImagesFiles.forEach(file => dt.items.add(file));
            document.getElementById('imageInput').files = dt.files;
        }

        function removeNewMainImage(index) {
            mainImagesFiles.splice(index, 1);
            updateMainImageInput();
            renderNewPreviews();
        }

        function renderNewPreviews() {
            const container = document.getElementById('imagePreviewContainer');
            // Remove previous "New" previews
            container.querySelectorAll('.new-image-preview').forEach(el => el.remove());
            
            mainImagesFiles.forEach((file, index) => {
                const reader = new FileReader();
                const div = document.createElement('div');
                div.className = 'aspect-video rounded-lg overflow-hidden border border-gray-200 relative group new-image-preview';
                
                reader.onload = function(e) {
                    const existingCount = container.querySelectorAll('input[name="existing_images[]"]').length;
                    const isMain = existingCount === 0 && index === 0;
                    
                    div.innerHTML = `
                        ${isMain ? '<div class="absolute top-1 left-1 bg-black bg-opacity-70 text-white text-[10px] px-2 py-0.5 rounded font-bold z-10">Main</div>' : ''}
                        <div class="absolute top-1 left-1 bg-green-500 bg-opacity-90 text-white text-[10px] px-2 py-0.5 rounded font-bold z-10 ${isMain ? 'mt-6' : ''}">New</div>
                        <button type="button" onclick="removeNewMainImage(${index})" class="absolute top-1 right-1 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-sm border border-white z-20">
                            <i class="fa-solid fa-xmark text-[10px]"></i>
                        </button>
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                    `;
                }
                container.appendChild(div);
                reader.readAsDataURL(file);
            });
        }
    </script>
@endsection
