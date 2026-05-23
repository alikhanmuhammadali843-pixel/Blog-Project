<x-app-layout>
<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800 flex items-center justify-center">

    <div class="w-full max-w-xl bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden transition-all duration-200">
        
        <div class="p-5 border-b border-neutral-100 bg-neutral-50/30 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold tracking-tight text-neutral-900">Edit Article</h2>
                <p class="text-xs text-neutral-500 mt-0.5">Update parameters, change categories, or refine your content layout.</p>
            </div>
            <a href="#" class="text-xs font-medium text-neutral-500 hover:text-neutral-900 border border-neutral-200 px-3 py-1.5 rounded-lg transition-all">Cancel</a>
        </div>

        <form action="{{ route('update.blog', $blog->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT') {{-- Required for update requests --}}

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Blog Title</label>
                <input type="text" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('blog_title') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="blog_title"
                       value="{{ old('blog_title', $blog->blog_title) }}">
                @error('blog_title')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Author Name</label>
                <input type="text" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('author_name') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="author_name"
                       value="{{ old('author_name', $blog->author_name) }}">
                @error('author_name')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Category</label>
                    <div class="relative">
                        <select class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('category') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all appearance-none cursor-pointer" 
                                name="category">
                            <option value="">Select Category</option>
                            <option value="ai_research" {{ old('category', $blog->category) == 'ai_research' ? 'selected' : '' }}>AI Research</option>
                            <option value="ai_tools" {{ old('category', $blog->category) == 'ai_tools' ? 'selected' : '' }}>AI Tools & Reviews</option>
                            <option value="generative_ai" {{ old('category', $blog->category) == 'generative_ai' ? 'selected' : '' }}>Generative AI</option>
                            <option value="machine_learning" {{ old('category', $blog->category) == 'machine_learning' ? 'selected' : '' }}>Machine Learning</option>
                            <option value="prompt_engineering" {{ old('category', $blog->category) == 'prompt_engineering' ? 'selected' : '' }}>Prompt Engineering</option>
                            <option value="ai_use_cases" {{ old('category', $blog->category) == 'ai_use_cases' ? 'selected' : '' }}>AI Real World Use Cases</option>
                            <option value="coding_development" {{ old('category', $blog->category) == 'coding_development' ? 'selected' : '' }}>Coding & Development</option>
                            <option value="system_design" {{ old('category', $blog->category) == 'system_design' ? 'selected' : '' }}>System Design</option>
                            <option value="devops_cloud" {{ old('category', $blog->category) == 'devops_cloud' ? 'selected' : '' }}>DevOps & Cloud</option>
                            <option value="tech_trends" {{ old('category', $blog->category) == 'tech_trends' ? 'selected' : '' }}>Tech Trends</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    @error('category')
                        <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                            <span class="w-1 h-1 rounded-full bg-red-600"></span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Status</label>
                    <div class="relative">
                        <select class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('status') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all appearance-none cursor-pointer" 
                                name="status">
                            <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    @error('status')
                        <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                            <span class="w-1 h-1 rounded-full bg-red-600"></span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Publish Date</label>
                <input type="date" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('publish_date') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="publish_date"
                       value="{{ old('publish_date', $blog->publish_date ? \Carbon\Carbon::parse($blog->publish_date)->format('Y-m-d') : '') }}">
                @error('publish_date')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Cover Image</label>
                
                @if($blog->blog_image)
                    <div class="mb-2 flex items-center gap-3 p-2 border border-neutral-100 rounded-lg bg-neutral-50/50">
                        <img src="{{ asset('storage/blogImages/' . $blog->blog_image) }}" 
                             alt="Current Cover" 
                             class="w-12 h-12 rounded object-cover border border-neutral-200 shadow-sm">
                        <div class="text-[11px] text-neutral-500">
                            <span class="block font-medium text-neutral-700">Current Image Active</span>
                            Leave empty if you don't want to change it.
                        </div>
                    </div>
                @endif

                <input type="file" 
                       class="w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-neutral-950 file:text-white hover:file:bg-neutral-800 file:cursor-pointer cursor-pointer border @error('blog_image') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 @enderror rounded-lg shadow-sm p-1" 
                       name="blog_image"
                       accept="image/*">
                @error('blog_image')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Blog Content</label>
                <textarea class="w-full px-3.5 py-2.5 text-sm bg-white text-neutral-900 border @error('blog_content') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all min-h-[140px] max-h-[320px] resize-y" 
                          name="blog_content">{{ old('blog_content', $blog->blog_content) }}</textarea>
                @error('blog_content')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="pt-2 border-t border-neutral-100 flex items-center justify-end">
                <button type="submit" 
                        class="w-full inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold text-white bg-neutral-950 hover:bg-neutral-800 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-neutral-950 focus:ring-offset-2 transition-all duration-150 cursor-pointer">
                    Save Changes & Update
                </button>
            </div>

        </form>
    </div>

</div>
</x-app-layout>