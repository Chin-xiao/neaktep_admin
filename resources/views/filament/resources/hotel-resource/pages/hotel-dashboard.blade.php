{{-- Tailwind CDN for instant high-end design --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: { 500: '#fb923c', 600: '#f97316', 700: '#ea580c' },
                },
                borderRadius: {
                    '4xl': '2rem',
                    '5xl': '2.5rem',
                    '6xl': '3rem',
                }
            }
        }
    }
</script>

<x-filament-panels::page>
    {{-- Main Container --}}
    <div wire:poll.10s class="bg-gray-50/50 dark:bg-[#050b18] min-h-screen p-4 md:p-10 rounded-6xl transition-colors duration-500 space-y-12">

        {{-- Header Section --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-b border-gray-200 dark:border-gray-800 pb-10">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-600">Cloud Sync Active</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black tracking-tighter text-gray-900 dark:text-white uppercase italic">Command Center</h2>
            </div>

            {{-- FIXED: Button with raw SVG to prevent Heroicon library crashes --}}
            <button wire:click="sendNotification" wire:loading.attr="disabled" class="group flex items-center justify-center gap-4 px-10 py-5 bg-gradient-to-br from-orange-500 to-red-600 text-white rounded-4xl font-black shadow-2xl hover:shadow-orange-500/40 transition-all hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-xs">
                <svg wire:loading.remove class="w-5 h-5 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <svg wire:loading class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span wire:loading.remove>Push to App</span>
                <span wire:loading>Syncing...</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            {{-- Left Side: Stats & Insights --}}
            <div class="lg:col-span-7 space-y-12">

                {{-- Stats Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-8 bg-white dark:bg-gray-800/40 backdrop-blur-2xl rounded-5xl border border-gray-200 dark:border-white/10 shadow-xl transition-all hover:scale-105">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 block italic">Inventory</span>
                        <div class="text-5xl font-black text-gray-900 dark:text-white leading-none tracking-tighter">{{ $totalHotels ?? 0 }}</div>
                        <p class="text-[10px] text-gray-400 mt-3 font-bold uppercase">Total Hotels</p>
                    </div>

                    <div class="p-8 bg-white dark:bg-gray-800/40 backdrop-blur-2xl rounded-5xl border border-gray-200 dark:border-white/10 shadow-xl border-b-4 border-b-emerald-500 transition-all hover:scale-105">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 block italic">Engagement</span>
                        <div class="text-5xl font-black text-emerald-600 leading-none tracking-tighter">{{ $popularCount ?? 0 }}</div>
                        <p class="text-[10px] text-gray-400 mt-3 font-bold uppercase">Popular Picks</p>
                    </div>

                    <div class="p-8 bg-white dark:bg-gray-800/40 backdrop-blur-2xl rounded-5xl border border-gray-200 dark:border-white/10 shadow-xl border-b-4 border-b-orange-500 transition-all hover:scale-105">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 block italic">Curation</span>
                        <div class="text-5xl font-black text-orange-500 leading-none tracking-tighter">{{ $bestTodayCount ?? 0 }}</div>
                        <p class="text-[10px] text-gray-400 mt-3 font-bold uppercase italic">Daily Deals 🔥</p>
                    </div>
                </div>

                {{-- AI Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-10 bg-gray-900 rounded-6xl text-white shadow-2xl relative overflow-hidden group">
                        <div class="relative z-10">
                            <h3 class="text-2xl font-black italic uppercase tracking-tighter">AI Optimizer</h3>
                            <p class="mt-4 text-gray-400 text-xs leading-relaxed font-medium">Monitoring <span class="text-orange-400">Siem Reap</span> demand. recommended rate: <span class="text-emerald-400 font-bold">+15%</span>.</p>
                            <div class="mt-6 flex gap-2">
                                <span class="h-1.5 w-8 rounded-full bg-orange-500"></span>
                                <span class="h-1.5 w-4 rounded-full bg-gray-700"></span>
                                <span class="h-1.5 w-4 rounded-full bg-gray-700"></span>
                            </div>
                        </div>
                        <svg class="absolute -right-10 -bottom-10 w-48 h-48 text-white/5 group-hover:scale-110 transition-transform duration-1000" fill="currentColor" viewBox="0 0 20 20"><path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1a1 1 0 112 0v1a1 1 0 11-2 0zM13.536 14.95a1 1 0 010-1.414l.707-.707a1 1 0 011.414 1.414l-.707.707a1 1 0 01-1.414 0zM6.464 14.95a1 1 0 01-1.414 0l-.707-.707a1 1 0 011.414-1.414l.707.707a1 1 0 010 1.414z"></path></svg>
                    </div>

                    <a href="{{ \App\Filament\Resources\HotelResource::getUrl('create') }}" class="p-10 bg-white dark:bg-gray-800/40 rounded-6xl border-2 border-dashed border-gray-200 dark:border-gray-700 flex flex-col items-center justify-center hover:border-orange-500 transition-all hover:bg-orange-50 group">
                        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-3xl flex items-center justify-center group-hover:rotate-12 transition-all">
                            <svg class="w-8 h-8 text-gray-400 group-hover:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="mt-6 font-black text-gray-400 uppercase text-[9px] tracking-[0.4em] group-hover:text-orange-600">Add New Property</span>
                    </a>
                </div>
            </div>

            {{-- Right Side: Mobile iPhone View --}}
            <div class="lg:col-span-5 flex justify-center sticky top-10">
                <div class="relative w-[320px] h-[650px] bg-white dark:bg-[#0c0c0c] rounded-[3rem] p-4 shadow-2xl border-[12px] border-gray-900 dark:border-[#222]">

                    {{-- Notch --}}
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-7 bg-gray-900 dark:bg-[#222] rounded-b-3xl z-30"></div>

                    <div class="w-full h-full bg-white rounded-[2rem] overflow-hidden flex flex-col relative shadow-inner">

                        {{-- App Status Bar --}}
                        <div class="pt-10 px-8 pb-4 flex justify-between items-center bg-white border-b border-gray-50">
                            <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <span class="text-[10px] font-black uppercase italic tracking-tighter text-gray-900 border-b-2 border-orange-500">Neaktep</span>
                            <div class="relative">
                                <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                        </div>

                        {{-- App Content --}}
                        <div class="flex-1 overflow-y-auto px-8 py-6 space-y-6 bg-gray-50/30">
                            <h4 class="text-2xl font-black text-gray-900 leading-none italic tracking-tighter">Find Your<br>Dream Stay</h4>

                            {{-- Preview Area --}}
                            <div class="space-y-4">
                                <div class="flex justify-between items-center px-1">
                                    <p class="text-[8px] uppercase font-black text-gray-400 tracking-widest italic">Live Preview</p>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></div>
                                        <span class="text-[8px] font-black uppercase text-orange-600 tracking-widest">Active Sync</span>
                                    </div>
                                </div>

                                @if(isset($previewHotel) && $previewHotel)
                                    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100 transform transition-all active:scale-95">
                                        <div class="relative">
                                            <img src="{{ $previewHotel->image_url ?? 'https://placehold.co/600x400' }}" class="h-36 w-full object-cover">
                                            <div class="absolute top-3 right-3 px-3 py-1.5 bg-white/95 rounded-2xl font-black text-[10px] text-gray-900 shadow-xl">
                                                ${{ number_format($previewHotel->price ?? 0, 0) }}
                                            </div>
                                        </div>
                                        <div class="p-4">
                                            <h5 class="text-sm font-black text-gray-900 uppercase truncate italic">{{ $previewHotel->name ?? 'Untitled Hotel' }}</h5>
                                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                                {{ $previewHotel->location ?? 'Unknown' }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="h-36 rounded-3xl border-2 border-dashed border-gray-100 flex flex-col items-center justify-center text-center p-6 bg-white/60">
                                        <p class="text-[9px] text-gray-400 italic font-black uppercase tracking-widest leading-relaxed">Select a property to sync.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- App Navbar --}}
                        <div class="p-6 bg-white border-t border-gray-50 flex justify-around items-center">
                            <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <div class="w-10 h-10 bg-gray-900 rounded-2xl flex items-center justify-center -mt-10 shadow-xl shadow-gray-900/30">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
