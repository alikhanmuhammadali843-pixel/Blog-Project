<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">

    <!-- PAGE HEADER -->
    <div class="max-w-7xl mx-auto mb-8 pb-6 border-b border-neutral-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Settings Panel</h1>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">System Config</span>
                </div>
                <p class="text-sm text-neutral-500 mt-0.5">Manage system configuration, notifications, and profile preferences.</p>
            </div>
        </div>
    </div>

    <!-- MAIN GRID CONTAINER -->
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- SUCCESS NOTIFICATION -->
        @if(session('success'))
            <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- LEFT & MIDDLE COLUMNS (SPAN 2 ON LARGE SCREENS) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- GENERAL SETTINGS CARD -->
                <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-neutral-100 bg-neutral-50/30">
                        <h2 class="text-sm font-semibold tracking-tight text-neutral-900">General Settings</h2>
                        <p class="text-xs text-neutral-500 mt-0.5">Basic details and regional configurations for your environment.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">App Name</label>
                            <input class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all" value="CRM System">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Email Address</label>
                            <input class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all" value="admin@crm.com">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Timezone</label>
                            <div class="relative">
                                <select class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all appearance-none cursor-pointer">
                                    <option>Asia/Karachi</option>
                                    <option>UTC</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NOTIFICATIONS CARD -->
                <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-neutral-100 bg-neutral-50/30">
                        <h2 class="text-sm font-semibold tracking-tight text-neutral-900">Notifications</h2>
                        <p class="text-xs text-neutral-500 mt-0.5">Control how and when you want to receive system system events.</p>
                    </div>
                    <div class="p-6 divide-y divide-neutral-100">
                        <!-- Toggle Row 1 -->
                        <div class="flex items-center justify-between py-3.5 first:pt-0 last:pb-0">
                            <div>
                                <span class="text-sm font-medium text-neutral-900">Email Alerts</span>
                                <p class="text-xs text-neutral-500">Receive summaries and transactional updates.</p>
                            </div>
                            <button type="button" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none bg-neutral-950" role="switch" aria-checked="true">
                                <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
                            </button>
                        </div>

                        <!-- Toggle Row 2 -->
                        <div class="flex items-center justify-between py-3.5 first:pt-0 last:pb-0">
                            <div>
                                <span class="text-sm font-medium text-neutral-900">SMS Alerts</span>
                                <p class="text-xs text-neutral-500">Get instant mobile text dispatch info.</p>
                            </div>
                            <button type="button" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none bg-neutral-200" role="switch" aria-checked="false">
                                <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-0"></span>
                            </button>
                        </div>

                        <!-- Toggle Row 3 -->
                        <div class="flex items-center justify-between py-3.5 first:pt-0 last:pb-0">
                            <div>
                                <span class="text-sm font-medium text-neutral-900">System Updates</span>
                                <p class="text-xs text-neutral-500">Stay informed on platform version adjustments.</p>
                            </div>
                            <button type="button" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none bg-neutral-950" role="switch" aria-checked="true">
                                <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (SPAN 1 ON LARGE SCREENS) -->
            <div class="space-y-6">

                <!-- PROFILE CARD -->
                <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-neutral-100 bg-neutral-50/30">
                        <h2 class="text-sm font-semibold tracking-tight text-neutral-900">Profile</h2>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="space-y-1">
                            <input class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all" value="Admin User">
                        </div>
                        <div class="space-y-1">
                            <input class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all" value="admin@crm.com">
                        </div>

                        <button class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                            Update Profile
                        </button>
                    </div>
                </div>

                <!-- SECURITY CARD -->
                <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-neutral-100 bg-neutral-50/30">
                        <h2 class="text-sm font-semibold tracking-tight text-neutral-900">Security</h2>
                    </div>
                    <div class="p-5 space-y-3">
                        <button class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-700 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                            Change Password
                        </button>

                        <button class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-700 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                            Enable 2FA
                        </button>
                    </div>
                </div>

                <!-- DANGER ZONE CARD -->
                <div class="bg-white border border-red-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-red-100 bg-red-50/20">
                        <h2 class="text-sm font-semibold tracking-tight text-red-800">Danger Zone</h2>
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-neutral-500 mb-4">Irreversible workspace cleanup actions. Please verify details carefully.</p>
                        <button class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-red-600 bg-red-50/60 border border-red-200 rounded-md shadow-sm hover:bg-red-100/80 hover:text-red-700 transition-all duration-150">
                            Delete Account
                        </button>
                    </div>
                </div>

            </div>

        </div>

        <!-- STICKY ACTION SAVE FOOTER PANEL -->
        <div class="p-4 bg-white border border-neutral-200 rounded-xl shadow-sm flex items-center justify-end gap-3">
            <button class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                Cancel
            </button>
            <button class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                Save Changes
            </button>
        </div>

    </div>

</div>

</x-app-layout>