<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            body { font-family: 'Inter', sans-serif; }
            .logo-text { font-family: 'Plus Jakarta Sans', sans-serif; }

            /* Custom Scrollbar for Sidebar */
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #f1f5f9; border-radius: 10px; }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(2px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeIn { animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        </style>
    </head>
    <body class="antialiased bg-[#fafafa] text-[#171717] overflow-x-hidden">
        
        <div class="min-h-screen flex">

            <!-- Sidebar: Fixed and Full Height -->
            <aside class="w-[240px] bg-white border-r border-[#efefef] fixed inset-y-0 left-0 z-50 hidden md:flex flex-col">
                
                <!-- Branding Area -->
                <div class="h-14 px-6 flex items-center border-b border-[#efefef] shrink-0">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-6 h-6 bg-[#171717] rounded flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex items-baseline space-x-1.5">
                            <span class="logo-text text-[13px] font-bold tracking-tight text-[#171717]">Forge</span>
                            <span class="text-[10px] font-medium text-[#737373]">Enterprise</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 overflow-y-auto px-3 py-4 custom-scrollbar">
                    @include('layouts.navigation')
                </div>

                <!-- Bottom Status -->
                <div class="px-6 py-3.5 border-t border-[#efefef] shrink-0 bg-[#fafafa]">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-medium text-[#737373]">v2.4 Live</span>
                        <div class="flex items-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#22c55e]"></div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area: Padding Fixed for Full Width -->
            <div class="flex-1 md:ml-[240px] min-h-screen flex flex-col">
                
                <main class="flex-1 p-0 animate-fadeIn">
                    
                    @isset($header)
                        <div class="h-14 px-8 border-b border-[#efefef] bg-white flex items-center mb-8">
                            <h2 class="text-[14px] font-semibold text-[#171717] tracking-tight">
                                {{ $header }}
                            </h2>
                        </div>
                    @endisset

                    <div class="w-full px-8 pb-12">
                        {{ $slot }}
                    </div>
                </main>

            </div>
        </div>

    </body>
</html>