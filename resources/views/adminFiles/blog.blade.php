<x-app-layout>
<div class="w-full min-h-screen space-y-6 px-4 md:px-6 py-6 font-sans antialiased text-neutral-800 max-w-5xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-neutral-200">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Blog Articles</h1>
            <p class="text-xs md:text-sm text-neutral-500 mt-0.5">Manage your publications and editorial drafts.</p>
        </div>
        <a href="{{route('form')}}" class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-medium text-white bg-neutral-950 hover:bg-neutral-800 rounded-lg shadow-sm transition-all">
            Add New Blog
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- BLOG CARDS GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($blog as $blogs)
        <div class="bg-white border border-neutral-200 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col overflow-hidden">
            {{-- Image Header --}}
            <div class="h-40 w-full bg-neutral-100 overflow-hidden">
                @if($blogs->blog_image)
                    <img src="{{ asset('storage/blogImages/' . $blogs->blog_image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-neutral-300">No Image</div>
                @endif
            </div>

            <div class="p-5 flex flex-col flex-grow">
                <div class="flex justify-between items-start mb-3">
                    <h3 class="font-bold text-lg text-neutral-900 leading-tight">{{ $blogs->blog_title }}</h3>
                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ strtolower($blogs->status) === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $blogs->status }}
                    </span>
                </div>

                <p class="text-xs text-neutral-500 mb-4">By {{ $blogs->author_name }} &bull; {{ $blogs->category }} &bull; {{ $blogs->publish_date }}</p>

                {{-- Scrollable Content Box --}}
                <div class="bg-neutral-50 p-4 rounded-lg text-sm text-neutral-600 italic h-32 overflow-y-auto mb-4 border border-neutral-100">
                    {{ $blogs->blog_content }}
                </div>

                <div class="flex items-center gap-2 mt-auto pt-4 border-t border-neutral-100">
                    <a href="{{ route('edit.blog', $blogs->id) }}" class="flex-1 text-center px-3 py-2 text-xs font-medium text-neutral-700 bg-white border border-neutral-200 rounded-lg hover:bg-neutral-50 transition-all">
                        Edit
                    </a>
                    <form action="{{ route('destroy.blog', $blogs->id) }}" method="POST" onsubmit="return confirm('Delete this blog?');" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-3 py-2 text-xs font-medium text-red-600 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100 transition-all">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <div class="col-span-full py-12 text-center text-neutral-400">No articles found.</div>
        @endforelse
    </div>
</div>
</x-app-layout>