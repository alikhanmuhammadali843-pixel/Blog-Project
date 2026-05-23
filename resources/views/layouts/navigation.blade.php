<nav x-data="{ open: false }" class="h-full w-full flex flex-col justify-between bg-transparent relative">
    
    <!-- Top Section: Navigation Links -->
    <div class="relative z-10">
        <!-- Section Label -->
        <div class="px-3 mb-2">
            <span class="text-[11px] font-medium text-[#a3a3a3]">Main Menu</span>
        </div>

        <div class="flex flex-col space-y-[2px]">

            <!-- Dashboard -->
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('dashboard') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('dashboard') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('Dashboard') }}</span>
            </x-nav-link>

            <!-- Blog -->
            <x-nav-link :href="route('blog')" :active="request()->routeIs('blog*')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('blog*') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('blog*') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z M14 2v4a2 2 0 002 2h4"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('Blog Posts') }}</span>
            </x-nav-link>

            <!-- Leads -->
            <x-nav-link :href="route('leads')" :active="request()->routeIs('leads*')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('leads*') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('leads*') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('All Leads') }}</span>
            </x-nav-link>

            <!-- Outreach Channel -->
            <x-nav-link :href="route('outreach')" :active="request()->routeIs('outreach*')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('outreach*') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('outreach*') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('Outreach Channel') }}</span>
            </x-nav-link>

            <!-- Outreach Page -->
            <x-nav-link :href="route('Outreach_page')" :active="request()->routeIs('Outreach_page*')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('Outreach_page*') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('Outreach_page*') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('Outreach Page') }}</span>
            </x-nav-link>

            <!-- Contact Submission -->
            <x-nav-link :href="route('contact_submission')" :active="request()->routeIs('contact_submission*')"
                class="group flex items-center px-3 py-2 rounded-md transition-colors duration-150 text-[#525252] hover:bg-[#f5f5f5] hover:text-[#171717] {{ request()->routeIs('settings*') ? 'bg-[#f5f5f5] text-[#171717] font-medium' : '' }}">
                <svg class="w-4 h-4 mr-2.5 stroke-[1.75] {{ request()->routeIs('contact_submission*') ? 'text-[#171717]' : 'text-[#737373] group-hover:text-[#171717]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                </svg>
                <span class="text-[13px] tracking-tight">{{ __('contact_submission') }}</span>
            </x-nav-link>

        </div>
    </div>

    <!-- Bottom User Section -->
    <div class="px-1 relative z-10">
        <div class="border-t border-[#efefef] pt-4 pb-2">
            
            <!-- User Identity -->
            <div class="flex items-center space-x-2.5 px-2 mb-3">
                <div class="w-7 h-7 rounded bg-[#171717] flex items-center justify-center text-white font-medium text-[12px]">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex flex-col min-w-0 flex-1">
                    <span class="text-[#171717] font-medium text-[13px] truncate tracking-tight">{{ Auth::user()->name }}</span>
                    <span class="text-[#a3a3a3] text-[10px] tracking-tight font-normal">Active Session</span>
                </div>
            </div>

            <!-- Action Area Inside Container -->
            <div class="flex flex-col space-y-[1px]">
                <!-- Profile Action -->
                <x-responsive-nav-link :href="route('profile.edit')"
                    class="group flex items-center px-2 py-1.5 rounded text-[#525252] text-[12px] transition-colors duration-150 hover:bg-[#f5f5f5] hover:text-[#171717] w-full">
                    <svg class="w-3.5 h-3.5 mr-2 text-[#737373] group-hover:text-[#171717] stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('Profile Settings') }}
                </x-responsive-nav-link>

                <!-- Logout Action -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="group flex items-center px-2 py-1.5 rounded text-[#737373] text-[12px] transition-colors duration-150 hover:bg-[#fef2f2] hover:text-[#991b1b] w-full">
                        <svg class="w-3.5 h-3.5 mr-2 text-[#a3a3a3] group-hover:text-[#991b1b] stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        {{ __('Sign Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
            
        </div>
    </div>

</nav>