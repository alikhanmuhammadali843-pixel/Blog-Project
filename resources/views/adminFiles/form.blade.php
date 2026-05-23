<!-- PAGE NAME: Create Blog Article -->

<x-app-layout>
<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800 flex items-center justify-center">

    <div class="w-full max-w-xl bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden transition-all duration-200">
        
        <!-- HEADER PANEL -->
        <div class="p-5 border-b border-neutral-100 bg-neutral-50/30">
            <h2 class="text-base font-semibold tracking-tight text-neutral-900">Create New Article</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Draft, categorize, and prepare your content for platform publication.</p>
        </div>

        <!-- FORM ROOT BODY -->
        <form action="{{ route('store.blog') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- BLOG TITLE -->
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Blog Title</label>
                <input type="text" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('blog_title') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="blog_title"
                       value="{{ old('blog_title') }}">
                @error('blog_title')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- AUTHOR NAME -->
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Author Name</label>
                <input type="text" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('author_name') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="author_name"
                       value="{{ old('author_name') }}">
                @error('author_name')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- GRID ROW FOR SEGMENTED CATEGORY & STATUS CONTROLS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <!-- CATEGORY -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Category</label>
                    <div class="relative">
                        <select class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('category') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all appearance-none cursor-pointer" 
                                name="category">
                            <option value="">Select Category</option>
                            <option value="ai_research" {{ old('category') == 'ai_research' ? 'selected' : '' }}>AI Research</option>

<option value="ai_tools" {{ old('category') == 'ai_tools' ? 'selected' : '' }}>AI Tools & Reviews</option>

<option value="generative_ai" {{ old('category') == 'generative_ai' ? 'selected' : '' }}>Generative AI</option>

<option value="machine_learning" {{ old('category') == 'machine_learning' ? 'selected' : '' }}>Machine Learning</option>

<option value="prompt_engineering" {{ old('category') == 'prompt_engineering' ? 'selected' : '' }}>Prompt Engineering</option>

<option value="ai_use_cases" {{ old('category') == 'ai_use_cases' ? 'selected' : '' }}>AI Real World Use Cases</option>

<option value="coding_development" {{ old('category') == 'coding_development' ? 'selected' : '' }}>Coding & Development</option>

<option value="system_design" {{ old('category') == 'system_design' ? 'selected' : '' }}>System Design</option>

<option value="devops_cloud" {{ old('category') == 'devops_cloud' ? 'selected' : '' }}>DevOps & Cloud</option>

<option value="tech_trends" {{ old('category') == 'tech_trends' ? 'selected' : '' }}>Tech Trends</option>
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

                <!-- STATUS -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Status</label>
                    <div class="relative">
                        <select class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('status') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all appearance-none cursor-pointer" 
                                name="status">
                            <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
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

            <!-- PUBLISH DATE -->
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Publish Date</label>
                <input type="date" 
                       class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border @error('publish_date') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all" 
                       name="publish_date"
                       value="{{ old('publish_date') }}">
                @error('publish_date')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- COVER IMAGE -->
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Cover Image</label>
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

            <!-- BLOG CONTENT -->
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Blog Content</label>
                <textarea class="w-full px-3.5 py-2.5 text-sm bg-white text-neutral-900 border @error('blog_content') border-red-300 focus:border-red-500 focus:ring-red-500 @else border-neutral-200 focus:border-neutral-900 focus:ring-neutral-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 transition-all min-h-[140px] max-h-[320px] resize-y" 
                          name="blog_content">{{ old('blog_content') }}</textarea>
                @error('blog_content')
                    <p class="text-xs font-medium text-red-600 mt-1 flex items-center gap-1">
                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- FORM SUBMISSION FOOTER ACTION -->
            <div class="pt-2 border-t border-neutral-100 flex items-center justify-end">
                <button type="submit" 
                        class="w-full inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold text-white bg-neutral-950 hover:bg-neutral-800 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-neutral-950 focus:ring-offset-2 transition-all duration-150 cursor-pointer">
                    Publish Article
                </button>
            </div>

        </form>
    </div>

</div>
</x-app-layout>