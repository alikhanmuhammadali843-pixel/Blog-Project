<x-app-layout>

    <style>
        body {
            background-color: #fafafa;
        }

        .saas-container {
            min-height: 100vh;
            padding: 2rem;
            background-color: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .saas-card {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }

        .saas-input {
            border: 1px solid #e5e5e5;
            background: #ffffff;
            box-shadow: inset 0 1px 2px 0 rgba(0, 0, 0, 0.02);
            transition: all 0.15s ease;
        }

        .saas-input:focus {
            outline: none;
            border-color: #a3a3a3;
            box-shadow: inset 0 1px 2px 0 rgba(0, 0, 0, 0.02), 0 0 0 2px rgba(0, 0, 0, 0.05);
        }

        .badge-base {
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }

        /* Status Badge Fallback Mapping Override */
        .status-new {
            background-color: #f4f4f5;
            color: #3f3f46;
            border: 1px solid #e4e4e7;
        }

        @media(max-width: 768px) {
            .saas-container {
                padding: 1rem;
            }
            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table-wrapper table {
                min-width: 900px;
            }
        }
    </style>

    <div class="saas-container max-w-[1600px] mx-auto text-zinc-900">

        <!-- HEADER SECTION -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-5 border-b border-zinc-200">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-zinc-900">All Leads</h1>
                    <span class="text-xs bg-zinc-100 border border-zinc-200 text-zinc-600 px-2 py-0.5 rounded font-medium">Database</span>
                </div>
                <p class="text-zinc-500 text-sm mt-1">Manage, filter, and track pipeline actions for customer leads.</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('leadform') }}"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-md bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-medium transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Lead
                </a>
            </div>
        </div>

        <!-- SUCCESS ALERT -->
        @if (session('successfull'))
            <div class="mb-6 p-4 rounded-md bg-zinc-50 border border-zinc-200 text-zinc-700 text-sm font-medium flex items-center gap-2.5">
                <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('successfull') }}
            </div>
        @endif

        <!-- MINIMAL METRICS OVERVIEW -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="saas-card p-5">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Total Leads</p>
                <div class="flex items-baseline justify-between mt-2">
                    <h2 class="text-2xl font-semibold text-zinc-900 tracking-tight">156</h2>
                    <span class="text-[11px] font-medium text-zinc-400">All time</span>
                </div>
            </div>

            <div class="saas-card p-5">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Qualified</p>
                <div class="flex items-baseline justify-between mt-2">
                    <h2 class="text-2xl font-semibold text-zinc-900 tracking-tight">89</h2>
                    <span class="text-[11px] font-medium text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">57% rate</span>
                </div>
            </div>

            <div class="saas-card p-5">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Contacted</p>
                <div class="flex items-baseline justify-between mt-2">
                    <h2 class="text-2xl font-semibold text-zinc-900 tracking-tight">112</h2>
                    <span class="text-[11px] font-medium text-zinc-400">In workflow</span>
                </div>
            </div>

            <div class="saas-card p-5">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">New This Week</p>
                <div class="flex items-baseline justify-between mt-2">
                    <h2 class="text-2xl font-semibold text-zinc-900 tracking-tight">23</h2>
                    <span class="text-[11px] font-medium text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">+14% growth</span>
                </div>
            </div>
        </div>

        <!-- SEARCH AND FILTERS CONTROLS -->
        <div class="saas-card p-4 mb-6 bg-zinc-50/50">
            <div class="flex flex-col lg:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="text"
                        placeholder="Search leads by name, email or company..."
                        class="saas-input w-full pl-3 pr-4 py-2 rounded-md text-sm text-zinc-800 placeholder-zinc-400">
                </div>

                <div class="grid grid-cols-2 lg:flex gap-2">
                    <select class="saas-input px-3 py-2 rounded-md text-sm text-zinc-700 bg-white min-w-[140px]">
                        <option>All Status</option>
                        <option>Qualified</option>
                        <option>Contacted</option>
                        <option>Lost</option>
                    </select>

                    <select class="saas-input px-3 py-2 rounded-md text-sm text-zinc-700 bg-white min-w-[140px]">
                        <option>Newest First</option>
                        <option>Oldest First</option>
                    </select>
                </div>

                <button class="px-4 py-2 rounded-md bg-white hover:bg-zinc-50 border border-zinc-200 text-zinc-700 text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                    Apply Filter
                </button>
            </div>
        </div>

        <!-- LEADS DATABASE TABLE -->
        <div class="saas-card overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between bg-white">
                <div>
                    <h3 class="text-sm font-medium text-zinc-900">Leads Directory</h3>
                </div>
                <div class="flex items-center gap-1.5 text-xs font-medium text-emerald-600 bg-emerald-50/60 border border-emerald-100 px-2 py-0.5 rounded">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                    Live Sync
                </div>
            </div>

            <div class="table-wrapper">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-zinc-100 bg-zinc-50/70 text-zinc-500 text-xs font-medium uppercase tracking-wider">
                            <th class="px-6 py-3.5 font-medium">Lead Details</th>
                            <th class="px-6 py-3.5 font-medium">Email Address</th>
                            <th class="px-6 py-3.5 font-medium">Company</th>
                            <th class="px-6 py-3.5 font-medium">Address</th>
                            <th class="px-6 py-3.5 font-medium">Status</th>
                            <th class="px-6 py-3.5 font-medium">Created Date</th>
                            <th class="px-6 py-3.5 font-medium text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-100 text-sm text-zinc-700">
                        @if ($leadData->isnotEmpty())
                            @foreach ($leadData as $data_show)
                                <tr class="hover:bg-zinc-50/60 transition-colors">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-md overflow-hidden bg-zinc-100 border border-zinc-200 flex items-center justify-center text-xs font-medium text-zinc-600 shrink-0">
                                                @if ($data_show->image)
                                                    <img src="{{ asset('storage/' . $data_show->image) }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ strtoupper(substr($data_show->lead, 0, 2)) }}
                                                @endif
                                            </div>
                                            <div>
                                                <span class="font-medium text-zinc-900 block">{{ $data_show->lead }}</span>
                                                <span class="text-xs text-zinc-400 block">Lead Owner</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-3.5 text-zinc-600 font-mono text-xs">
                                        {{ $data_show->email }}
                                    </td>

                                    <td class="px-6 py-3.5 text-zinc-600">
                                        {{ $data_show->company }}
                                    </td>

                                    <td class="px-6 py-3.5 text-zinc-500 max-w-[200px] truncate">
                                        {{ $data_show->company_address }}
                                    </td>

                                    <td class="px-6 py-3.5">
                                        <span class="badge-base status-new border border-zinc-200">
                                            {{ $data_show->status }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-3.5 text-zinc-500 text-xs">
                                        {{ $data_show->created_date }}
                                    </td>

                                    <td class="px-6 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <!-- VIEW -->
                                            <a href="{{ route('show_lead', $data_show->slug) }}"
                                                class="px-2.5 py-1 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition-colors shadow-sm">
                                                View
                                            </a>

                                            <!-- EDIT -->
                                            <a href="{{ route('lead.edit', $data_show->slug) }}"
                                                class="px-2.5 py-1 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition-colors shadow-sm">
                                                Edit
                                            </a>

                                            <!-- DELETE -->
                                            <button class="px-2.5 py-1 rounded border border-transparent hover:border-red-200 bg-transparent hover:bg-red-50 text-zinc-400 hover:text-red-600 text-xs font-medium transition-colors">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center py-14 text-zinc-400 font-medium bg-zinc-50/30">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-5 h-5 text-zinc-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"></path>
                                        </svg>
                                        <span>No Leads Found</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- PREMIUM COMPACT PAGINATION -->
            <div class="px-6 py-4 border-t border-zinc-100 flex items-center justify-between bg-white text-xs">
                <p class="text-zinc-500 font-medium">
                    Showing Leads Data
                </p>

                <div class="flex items-center gap-1.5">
                    <button class="px-2.5 py-1.5 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-600 font-medium transition-colors shadow-sm disabled:opacity-50">
                        Prev
                    </button>

                    <button class="px-2.5 py-1.5 rounded border border-zinc-900 bg-zinc-900 text-white font-medium shadow-sm">
                        1
                    </button>

                    <button class="px-2.5 py-1.5 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-600 font-medium transition-colors shadow-sm">
                        2
                    </button>

                    <button class="px-2.5 py-1.5 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-600 font-medium transition-colors shadow-sm">
                        Next
                    </button>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>