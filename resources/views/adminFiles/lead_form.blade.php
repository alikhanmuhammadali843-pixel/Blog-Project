<x-app-layout>

<style>
    body {
        background: #f8fafc;
    }

    /* Premium Minimal Focus Reset */
    .crm-input:focus,
    .crm-select:focus,
    .crm-textarea:focus {
        outline: none;
        border-color: #cbd5e1;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
</style>

<div class="min-h-screen bg-slate-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-5 border-b border-slate-200">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-600 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-semibold text-slate-900 tracking-tight">Create Lead</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Add a fresh lead into your CRM pipeline and sales workflow.</p>
                </div>
            </div>

            <a href="#" class="inline-flex items-center gap-2 px-3 py-2 border border-slate-200 bg-white rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back To Leads
            </a>
        </div>

        <!-- Form Card Container -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            
            <!-- Subtle Sub-Header Area -->
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-medium text-slate-800">Lead Profile Details</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Provide accurate context for optimal segmentation.</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium tracking-wider bg-slate-200/60 text-slate-700 uppercase">
                    CRM Entry
                </span>
            </div>

            <!-- Form -->
            <form action="{{ route('leads.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                    <!-- Lead Name -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Lead Name
                        </label>
                        <input
                            type="text"
                            name="lead"
                            class="crm-input w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-slate-400 transition"
                            placeholder="Enter lead full name">

                        @error('lead')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            class="crm-input w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-slate-400 transition"
                            placeholder="Enter email address">

                        @error('email')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Company -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Company Name
                        </label>
                        <input
                            type="text"
                            name="company"
                            class="crm-input w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-slate-400 transition"
                            placeholder="Enter company name">

                        @error('company')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Lead Status
                        </label>
                        <select name="status" class="crm-select w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:border-slate-400 transition">
                            <option value="">Select Status</option>
                            <option value="New">New</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Qualified">Qualified</option>
                            <option value="Lost">Lost</option>
                            <option value="Converted">Converted</option>
                        </select>

                        @error('status')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Outreach -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Outreach Channel
                        </label>
                        <select name="Outreach" class="crm-select w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:border-slate-400 transition">
                            <option value="">Select Outreach</option>
                            <option value="Cold Call">Cold Call</option>
                            <option value="Cold Email">Cold Email</option>
                            <option value="Cold DM">Cold DM</option>
                        </select>

                        @error('Outreach')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div class="flex flex-col">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Created Date
                        </label>
                        <input
                            type="date"
                            name="created_date"
                            value="{{ date('Y-m-d') }}"
                            class="crm-input w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:border-slate-400 transition">

                        @error('created_date')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="flex flex-col md:col-span-2">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Lead Image
                        </label>
                        <div class="relative w-full border border-slate-200 bg-slate-50/50 rounded-lg p-3 hover:bg-slate-50 transition group">
                            <input
                                type="file"
                                name="image"
                                class="crm-file absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded border border-slate-200 bg-white flex items-center justify-center text-slate-400 group-hover:text-slate-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-slate-600">Click to upload lead documentation or photo</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">PNG, JPG up to 5MB</p>
                                </div>
                            </div>
                        </div>

                        @error('image')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="flex flex-col md:col-span-2">
                        <label class="text-xs font-medium text-slate-700 mb-1.5">
                            Company Address
                        </label>
                        <textarea
                            name="company_address"
                            rows="3"
                            class="crm-textarea w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-slate-400 transition resize-none"
                            placeholder="Enter full organizational or primary branch address..."></textarea>

                        @error('company_address')
                            <div class="text-red-500 text-xs font-medium mt-1.5 flex items-center gap-1">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                </div>

                <!-- Footer Operations -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="reset" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 rounded-lg text-xs font-medium transition shadow-sm">
                        Clear Form
                    </button>

                    <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-medium transition shadow-sm">
                        Create Lead
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

</x-app-layout>