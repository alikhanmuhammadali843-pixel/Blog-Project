<x-app-layout>

<div class="min-h-screen bg-neutral-50/50 py-8 px-4 sm:px-6 lg:px-8 font-sans antialiased text-neutral-800">

    <!-- PAGE HEADER -->
    <div class="max-w-4xl mx-auto mb-8 pb-6 border-b border-neutral-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-neutral-900">New Outreach Entry</h1>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">CRM Workflow</span>
                </div>
                <p class="text-sm text-neutral-500 mt-0.5">Log and track outreach entries to build out your communication funnel.</p>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-neutral-100 text-neutral-800 border border-neutral-200">⚡ Fast Entry</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-neutral-100 text-neutral-800 border border-neutral-200">📊 Score Tracking</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-neutral-100 text-neutral-800 border border-neutral-200">🎯 Lead Mapping</span>
            </div>
        </div>
    </div>

    <!-- FORM CONTAINER -->
    <div class="max-w-4xl mx-auto">
        <div class="bg-white border border-neutral-200 rounded-xl shadow-sm overflow-hidden">
            
            <form action="{{ route('Outreach_form.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- NOTES (SPAN 2 COLS ON DESKTOP) -->
                    <div class="md:col-span-2 space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Notes</label>
                        <input type="text" name="notes" placeholder="Write context or summary details..." class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all">
                        
                        @error('notes')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- SCORE -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Score</label>
                        <input type="number" name="score" placeholder="0-100" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all">
                        
                        @error('score')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- LEAD SELECTION -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Lead</label>
                        <div class="relative">
                            <select name="lead_id" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all appearance-none cursor-pointer">
                                <option value="">Select Target Lead</option>
                                @if($lead->isNotEmpty())
                                    @foreach($lead as $leads)
                                        <option value="{{$leads->id}}">{{$leads->id}} {{$leads->lead}}</option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        @error('lead_id')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- CHANNEL SELECTION -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Channel</label>
                        <div class="relative">
                            <select name="channel_id" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all appearance-none cursor-pointer">
                                <option value="">Select Channel</option>
                                @if($channel->isNotEmpty())
                                    @foreach($channel as $channels)
                                        <option value="{{$channels->id}}">{{$channels->id}} {{$channels->reach}}</option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        @error('channel_id')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- DATE TIME -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Date Time</label>
                        <input type="datetime-local" name="date_time" value="{{date('Y-m-d\TH:i')}}" class="w-full px-3.5 py-2 text-sm bg-white text-neutral-900 border border-neutral-200 rounded-lg shadow-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all">
                        
                        @error('date_time')
                            <div class="text-red-500 text-xs font-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- FORM CONTROLS PANEL -->
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-neutral-100">
                    <button type="reset" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-neutral-600 bg-white border border-neutral-200 rounded-md shadow-sm hover:bg-neutral-50 hover:text-neutral-900 transition-all duration-150">
                        Clear
                    </button>

                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium text-white bg-neutral-900 border border-transparent rounded-md shadow-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 transition-all duration-150">
                        Save Outreach
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</x-app-layout>