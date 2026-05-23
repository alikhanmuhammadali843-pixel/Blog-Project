<x-app-layout>

    <div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">
        
        <!-- Header Section -->
        <div class="max-w-4xl mx-auto mb-8 pb-6 border-b border-neutral-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-neutral-900 rounded-lg flex items-center justify-center shadow-sm shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Edit Lead Details</h1>
                    <p class="text-sm text-neutral-500 mt-1">Modify the options below to update your lead information inside the CRM</p>
                </div>
            </div>
        </div>

        <!-- Form Card Container -->
        <div class="max-w-4xl mx-auto bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
            
            <form action="{{ route('lead.update', $lead->slug) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- Input Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Lead Name -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Lead Name</label>
                        <input type="text" name="lead" value="{{ $lead->lead }}"
                            class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all placeholder-neutral-400">
                        @error('lead')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Email Address</label>
                        <input type="email" name="email" value="{{ $lead->email }}"
                            class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all placeholder-neutral-400">
                        @error('email')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Company Name -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Company Name</label>
                        <input type="text" name="company" value="{{ $lead->company }}"
                            class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all placeholder-neutral-400">
                        @error('company')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Company Address -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Company Address</label>
                        <input type="text" name="company_address" value="{{ $lead->company_address }}"
                            class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all placeholder-neutral-400">
                        @error('company_address')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Lead Status Selection -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Lead Status</label>
                        <div class="relative">
                            <select name="status" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all appearance-none cursor-pointer">
                                <option value="New" {{ $lead->status == 'New' ? 'selected' : '' }}>New</option>
                                <option value="Contacted" {{ $lead->status == 'Contacted' ? 'selected' : '' }}>Contacted</option>
                                <option value="Qualified" {{ $lead->status == 'Qualified' ? 'selected' : '' }}>Qualified</option>
                                <option value="Lost" {{ $lead->status == 'Lost' ? 'selected' : '' }}>Lost</option>
                                <option value="Converted" {{ $lead->status == 'Converted' ? 'selected' : '' }}>Converted</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('status')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date Selection Input -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Created Date</label>
                        <input type="date" name="created_date" value="{{ $lead->created_date }}"
                            class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all">
                        @error('created_date')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- Footer Operations Control Panel -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-100">
                    <button type="reset" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                        Clear Modifications
                    </button>

                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                        Save Lead Updates
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>