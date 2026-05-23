<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">

    <!-- PAGE HEADER -->
    <div class="max-w-7xl mx-auto mb-8 pb-6 border-b border-neutral-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Outreach Manager</h1>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">Live Tracker</span>
                </div>
                <p class="text-sm text-neutral-500 mt-0.5">Track & manage outreach performance leads</p>
            </div>
            
            <div>
                <a href="{{ route('Outreach_form') }}" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                    + Add New Lead
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTAINER -->
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- SUCCESS NOTIFICATION -->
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

        <!-- DATA BOARD CONTAINER -->
        <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
            
            <!-- SEARCH CONTROLS -->
            <div class="p-4 border-b border-neutral-100 bg-neutral-50/30">
                <div class="relative max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search outreach leads..." class="w-full pl-9 pr-4 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all">
                </div>
            </div>

            <!-- RESPONSIVE TABLE DATA -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50/70 border-b border-neutral-100">
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500">Lead Name</th>
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500">Channel Name</th>
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500">Notes</th>
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500">Score</th>
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500">Date</th>
                            <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-neutral-500 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-sm text-neutral-700">
                        @if ($outReach->isnotEmpty())
                            @foreach ($outReach as $outReaches)
                                <tr class="hover:bg-neutral-50/50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-medium text-neutral-900 whitespace-nowrap">
                                        {{ $outReaches->lead->lead ?? 'No Lead' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-neutral-100 text-neutral-800 border border-neutral-200">
                                            {{ $outReaches->channel->reach ?? 'No Channel' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs truncate">
                                        {{ $outReaches->notes }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            {{ $outReaches->score }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-neutral-500 text-xs">
                                        {{ $outReaches->date_time }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-neutral-700 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                                                View
                                            </button>
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-neutral-700 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                                                Edit
                                            </button>
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-red-50 hover:text-red-700 transition-all duration-150">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-neutral-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <svg class="w-8 h-8 text-neutral-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                                        </svg>
                                        <span>No Outreach Leads Found</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

</x-app-layout>