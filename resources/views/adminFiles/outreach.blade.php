<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">

    <!-- HEADER / HERO SECTION -->
    <div class="max-w-6xl mx-auto mb-8 pb-6 border-b border-neutral-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-neutral-900 rounded-lg flex items-center justify-center shadow-sm shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Outreach Channel</h1>
                    <p class="text-sm text-neutral-500 mt-0.5">Manage and track high performance outreach leads</p>
                </div>
            </div>
            
            <a href="{{route('channelForm')}}" class="inline-flex items-center justify-center h-9 px-4 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150 shrink-0 self-start sm:self-auto">
                + Add New Lead
            </a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto space-y-6">

        <!-- SUCCESS ALERT -->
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

        <!-- MAIN TABLE CARD -->
        <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
            
            <!-- Filter Bar -->
            <div class="p-4 border-b border-neutral-100 bg-neutral-50/50">
                <div class="relative max-w-md">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search outreach leads..." 
                        class="w-full pl-9 pr-4 py-1.5 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all placeholder-neutral-400">
                </div>
            </div>

            <!-- Table Container -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] border-collapse text-left">
                    <thead>
                        <tr class="bg-neutral-50 border-b border-neutral-200">
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-neutral-500">Channel Name</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-neutral-500">Reach</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-neutral-500 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-100">
                        @if ($channel->isnotEmpty())
                            @foreach ($channel as $leads)
                                <tr class="hover:bg-neutral-50/50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900">
                                        Outreach Channel
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-neutral-100 text-neutral-800 border border-neutral-200/60">
                                            {{ $leads->reach }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-neutral-700 hover:text-neutral-900 hover:bg-neutral-100 rounded-md transition-all">
                                                View
                                            </button>
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-neutral-700 hover:text-neutral-900 hover:bg-neutral-100 rounded-md transition-all">
                                                Edit
                                            </button>
                                            <button class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-all">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 text-neutral-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25-2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                                        </svg>
                                        <span class="text-sm font-medium text-neutral-400">No Outreach Channels Found</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Table Footer Status Controls -->
            <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/30 flex items-center justify-between text-xs font-medium text-neutral-400 tracking-wide uppercase">
                <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                    <span>Live Outreach Database</span>
                </div>
                <span>Production Mode</span>
            </div>

        </div>

    </div>

</div>

</x-app-layout>