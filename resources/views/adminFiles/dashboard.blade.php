<x-app-layout>

    <style>
        body {
            background: #ffffff !important;
            font-family: 'Inter', -apple-system, sans-serif;
        }

        /* Notion-like flat borderless cards with fine divider definitions */
        .minimal-workspace {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 2rem 2.5rem;
        }

        /* Stat Counter blocks mimicking clean workspace matrices */
        .stat-block {
            padding: 1.25rem 0;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        /* Subtle modern chart placeholder line simulating data trends without clutter */
        .sparkline-container {
            display: flex;
            align-items: flex-end;
            gap: 3px;
            height: 24px;
            width: 75px;
        }

        .sparkline-bar {
            width: 5px;
            background: #E5E5E5;
            border-radius: 1px;
            transition: background 0.2s ease;
        }

        .stat-block:hover .sparkline-bar {
            background: #1A1A1A;
        }

        /* Modern SVG Line Chart Container */
        .chart-container {
            width: 100%;
            border-top: 1px solid #F3F3F3;
            padding-top: 1.5rem;
        }

        .chart-axis-text {
            font-size: 11px;
            fill: #8A8A8A;
            font-family: 'Inter', sans-serif;
        }

        .chart-label-text {
            font-size: 10px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.05em;
        }

        /* ========================================================= */
        /* ========================================================= */
        @keyframes dynamicWaveMain {
            0%   { transform: translateY(0px) scaleY(1); }
            33%  { transform: translateY(3px) scaleY(0.96); }
            66%  { transform: translateY(-2px) scaleY(1.03); }
            100% { transform: translateY(0px) scaleY(1); }
        }

        @keyframes dynamicWaveMuted {
            0%   { transform: translateY(0px) scaleY(1); }
            40%  { transform: translateY(-3px) scaleY(1.04); }
            70%  { transform: translateY(2px) scaleY(0.97); }
            100% { transform: translateY(0px) scaleY(1); }
        }

        @keyframes dynamicWaveFine {
            0%   { transform: translateY(0px) scaleY(1); }
            25%  { transform: translateY(2px) scaleY(0.98); }
            75%  { transform: translateY(-4px) scaleY(1.02); }
            100% { transform: translateY(0px) scaleY(1); }
        }

        /* Assigning organic movement to the vector components */
        .live-path-main {
            animation: dynamicWaveMain 5s ease-in-out infinite;
            transform-origin: center;
        }

        .live-path-muted {
            animation: dynamicWaveMuted 6s ease-in-out infinite;
            transform-origin: center;
        }

        .live-path-fine {
            animation: dynamicWaveFine 4s ease-in-out infinite;
            transform-origin: center;
        }

        @media (max-width: 768px) {
            .minimal-workspace {
                padding: 1.5rem 1.25rem;
            }
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>

    <div class="minimal-workspace antialiased">

        <div class="border-b border-neutral-200 pb-6 mb-8 flex flex-col md:flex-row md:items-baseline md:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">
                    Workspace Overview
                </h1>
                <p class="text-sm text-neutral-400 mt-1">
                    Central monitor for Tech Exposure Hub metrics, active community inquiries, and qualified reader leads.
                </p>
            </div>
            <div class="text-xs text-neutral-400 font-medium">
                Active Session &middot; {{ Auth::user()->name }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 border-b border-neutral-100 pb-8 mb-8 stats-grid">
            
            <div class="stat-block">
                <span class="text-xs font-medium text-neutral-400 uppercase tracking-wider">Total Articles</span>
                <div class="flex items-baseline justify-between mt-1">
                    <span class="text-3xl font-bold tracking-tight text-neutral-900">
                        {{ $blogCount }}
                    </span>
                    <div class="sparkline-container">
                        <div class="sparkline-bar" style="height: 40%"></div>
                        <div class="sparkline-bar" style="height: 55%"></div>
                        <div class="sparkline-bar" style="height: 45%"></div>
                        <div class="sparkline-bar" style="height: 70%"></div>
                        <div class="sparkline-bar" style="height: 60%"></div>
                        <div class="sparkline-bar" style="height: 85%"></div>
                        <div class="sparkline-bar" style="height: 95%; background: #1A1A1A;"></div>
                    </div>
                </div>
                <span class="text-xs text-neutral-400 mt-1">Published live on network hub</span>
            </div>

            <div class="stat-block">
                <span class="text-xs font-medium text-neutral-400 uppercase tracking-wider">Contact Messages</span>
                <div class="flex items-baseline justify-between mt-1">
                    <span class="text-3xl font-bold tracking-tight text-neutral-900">
                        {{ $contactCount }}
                    </span>
                    <div class="sparkline-container">
                        <div class="sparkline-bar" style="height: 30%"></div>
                        <div class="sparkline-bar" style="height: 45%"></div>
                        <div class="sparkline-bar" style="height: 35%"></div>
                        <div class="sparkline-bar" style="height: 50%"></div>
                        <div class="sparkline-bar" style="height: 75%"></div>
                        <div class="sparkline-bar" style="height: 65%"></div>
                        <div class="sparkline-bar" style="height: 80%; background: #1A1A1A;"></div>
                    </div>
                </div>
                <span class="text-xs text-neutral-400 mt-1">User transmissions received</span>
            </div>

            <div class="stat-block">
                <span class="text-xs font-medium text-neutral-400 uppercase tracking-wider">Total Leads</span>
                <div class="flex items-baseline justify-between mt-1">
                    <span class="text-3xl font-bold tracking-tight text-neutral-900">
                        {{ $leadCount }}
                    </span>
                    <div class="sparkline-container">
                        <div class="sparkline-bar" style="height: 50%"></div>
                        <div class="sparkline-bar" style="height: 40%"></div>
                        <div class="sparkline-bar" style="height: 65%"></div>
                        <div class="sparkline-bar" style="height: 55%"></div>
                        <div class="sparkline-bar" style="height: 80%"></div>
                        <div class="sparkline-bar" style="height: 70%"></div>
                        <div class="sparkline-bar" style="height: 90%; background: #1A1A1A;"></div>
                    </div>
                </div>
                <span class="text-xs text-neutral-400 mt-1">Qualified growth records</span>
            </div>

        </div>

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-neutral-900">Growth & Engagement Activity</h2>
                    <p class="text-xs text-neutral-400 mt-0.5">Real-time dynamic visualization tracking active streaming infrastructure pipelines</p>
                </div>
                
                <div class="flex items-center gap-4 text-xs font-medium text-neutral-500">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-0.5 bg-neutral-900 inline-block"></span> Articles
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-0.5 bg-neutral-400 inline-block"></span> Inquiries
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-0.5 bg-neutral-300 inline-block"></span> CRM Leads
                    </div>
                </div>
            </div>

            <div class="chart-container">
                <svg viewBox="0 0 1000 280" class="w-full h-auto overflow-visible">
                    <line x1="0" y1="20" x2="1000" y2="20" stroke="#F5F5F5" stroke-width="1" />
                    <line x1="0" y1="90" x2="1000" y2="90" stroke="#F5F5F5" stroke-width="1" />
                    <line x1="0" y1="160" x2="1000" y2="160" stroke="#F5F5F5" stroke-width="1" />
                    <line x1="0" y1="230" x2="1000" y2="230" stroke="#EAEAEA" stroke-width="1" />

                    <g class="live-path-main">
                        <path d="M 50 190 Q 200 140 350 155 T 650 80 T 950 40" fill="none" stroke="#1A1A1A" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="950" cy="40" r="4" fill="#1A1A1A" />
                        <text x="960" y="44" fill="#1A1A1A" class="chart-label-text">ARTICLES</text>
                    </g>

                    <g class="live-path-muted">
                        <path d="M 50 210 Q 200 190 350 130 T 650 140 T 950 95" fill="none" stroke="#8A8A8A" stroke-width="1.75" stroke-dasharray="4,3" stroke-linecap="round"/>
                        <circle cx="950" cy="95" r="3.5" fill="#8A8A8A" />
                        <text x="960" y="99" fill="#8A8A8A" class="chart-label-text">INQUIRIES</text>
                    </g>

                    <g class="live-path-fine">
                        <path d="M 50 140 Q 200 160 350 100 T 650 110 T 950 65" fill="none" stroke="#C2C2C2" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="950" cy="65" r="3.5" fill="#C2C2C2" />
                        <text x="960" y="69" fill="#8A8A8A" class="chart-label-text">CRM LEADS</text>
                    </g>

                    <text x="50" y="255" class="chart-axis-text" text-anchor="middle">Jan</text>
                    <text x="230" y="255" class="chart-axis-text" text-anchor="middle">Feb</text>
                    <text x="410" y="255" class="chart-axis-text" text-anchor="middle">Mar</text>
                    <text x="590" y="255" class="chart-axis-text" text-anchor="middle">Apr</text>
                    <text x="770" y="255" class="chart-axis-text" text-anchor="middle">May</text>
                    <text x="950" y="255" class="chart-axis-text" text-anchor="middle">Current</text>
                </svg>
            </div>
        </div>

    </div>

</x-app-layout>