<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">
    <div class="max-w-5xl mx-auto">

        <!-- Top Header Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 mb-8 border-b border-neutral-200">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Lead Profile</h1>
                <p class="text-sm text-neutral-500 mt-1">Complete overview and CRM insights of your selected lead</p>
            </div>

            <a href="#" class="inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-neutral-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-colors duration-150 group">
                <svg class="w-3.5 h-3.5 text-neutral-400 group-hover:text-neutral-600 transition-colors duration-150" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back To Leads
            </a>
        </div>

        <!-- Premium Minimalist Hero Card Area -->
        <div class="bg-white border border-neutral-200 rounded-xl p-6 mb-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                
                <div class="flex items-center gap-4">
                    <!-- Clean Letter Avatar -->
                    <div class="w-14 h-14 rounded-lg bg-neutral-100 border border-neutral-200 flex items-center justify-center text-lg font-semibold text-neutral-700 select-none shadow-sm shrink-0">
                        {{ strtoupper(substr($show->lead,0,1)) }}
                    </div>

                    <div class="space-y-0.5">
                        <h2 class="text-lg font-medium text-neutral-900 tracking-tight">{{$show->lead}}</h2>
                        <p class="text-sm text-neutral-500">{{$show->email}}</p>
                    </div>
                </div>

                <!-- Soft Interactive Status Badge -->
                <div class="sm:self-center">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-full bg-neutral-100 text-neutral-800 border border-neutral-200/60 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-neutral-400 animate-pulse"></span>
                        {{$show->status}}
                    </span>
                </div>

            </div>
        </div>

        <!-- Details Structural Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Company -->
            <div class="bg-white border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-neutral-300 transition-colors duration-150">
                <div class="text-xs font-medium uppercase tracking-wider text-neutral-400 mb-1.5">
                    Company Name
                </div>
                <div class="text-sm font-medium text-neutral-900">
                    {{$show->company}}
                </div>
            </div>

            <!-- Email -->
            <div class="bg-white border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-neutral-300 transition-colors duration-150">
                <div class="text-xs font-medium uppercase tracking-wider text-neutral-400 mb-1.5">
                    Email Address
                </div>
                <div class="text-sm font-medium text-neutral-900 break-all">
                    {{$show->email}}
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-neutral-300 transition-colors duration-150">
                <div class="text-xs font-medium uppercase tracking-wider text-neutral-400 mb-1.5">
                    Lead Status
                </div>
                <div class="text-sm font-medium text-neutral-900">
                    {{$show->status}}
                </div>
            </div>

            <!-- Date -->
            <div class="bg-white border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-neutral-300 transition-colors duration-150">
                <div class="text-xs font-medium uppercase tracking-wider text-neutral-400 mb-1.5">
                    Date Created
                </div>
                <div class="text-sm font-medium text-neutral-900">
                    {{$show->created_date}}
                </div>
            </div>

            <!-- Address (Full Width) -->
            <div class="md:col-span-2 bg-white border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-neutral-300 transition-colors duration-150">
                <div class="text-xs font-medium uppercase tracking-wider text-neutral-400 mb-1.5">
                    Company Address
                </div>
                <div class="text-sm text-neutral-600 leading-relaxed font-normal">
                    {{$show->company_address}}
                </div>
            </div>

        </div>

        <!-- Bottom Action Elements Toolbar -->
        <div class="mt-8 pt-6 border-t border-neutral-200 flex flex-wrap gap-3 items-center justify-start">
            <button class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                Edit Lead
            </button>

            <button class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-red-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-red-50 hover:text-red-700 hover:border-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-150">
                Delete Lead
            </button>
        </div>

    </div>
</div>

</x-app-layout>