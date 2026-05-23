<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">

    <!-- HEADER / HERO SECTION -->
    <div class="max-w-3xl mx-auto mb-8 pb-6 border-b border-neutral-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-neutral-900 rounded-lg flex items-center justify-center shadow-sm shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Outreach Channel Form</h1>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">Production</span>
                </div>
                <p class="text-sm text-neutral-500 mt-0.5">Create & manage your outreach pipelines</p>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto space-y-6">

        <!-- SUCCESS MESSAGE -->
        @if (session('successfull'))
            <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm font-medium text-emerald-800">
                    {{ session('successfull') }}
                </span>
            </div>
        @endif

        <!-- FORM CARD CONTAINER -->
        <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
            
            <form action="{{ route('outreach.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6">

                    <!-- CHANNEL SELECTION -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Outreach Channel</label>
                        
                        <div class="relative">
                            <select name="reach" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all appearance-none cursor-pointer">
                                <option value="">Select Channel</option>
                                <option value="Cold Call">Cold Call</option>
                                <option value="Cold Email">Cold Email</option>
                                <option value="Cold DM">Cold DM</option>
                            </select>
                            
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        @error('reach')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- FOOTER OPERATIONS CONTROL PANEL -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-100">
                    <button type="reset" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                        Clear
                    </button>

                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                        + Add Channel
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>