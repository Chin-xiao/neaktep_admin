<x-filament-panels::page>
    <div class="space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-1000">

        {{-- NEW: Global Selection Buttons (Monthly/Daily) --}}
        {{-- This renders the filters you defined in Dashboard.php --}}
        <div class="filters-section p-2 bg-slate-50/50 rounded-[2rem] border border-slate-100">
            {{ $this->filtersForm }}
        </div>

        {{-- 1. TOP STATS ROW --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- These widgets now listen to the filters above --}}
            @livewire(\App\Filament\Widgets\StatsOverview::class, ['filters' => $this->filters])
        </div>

        {{-- 2. DUAL CHART LAYOUT --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Revenue Chart (Blue) --}}
            <div class="p-8 bg-white rounded-[3rem] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                 <div class="flex items-center gap-3 mb-6 px-2">
                    <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
                    <h3 class="text-xs font-black uppercase italic text-slate-400 tracking-[0.4em]">Financial Hub ($)</h3>
                </div>
                @livewire(\App\Filament\Widgets\RevenueChart::class, ['filters' => $this->filters])
            </div>

            {{-- Booking Count Chart (Emerald) --}}
            <div class="p-8 bg-white rounded-[3rem] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                <div class="flex items-center gap-3 mb-6 px-2">
                    <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                    <h3 class="text-xs font-black uppercase italic text-slate-400 tracking-[0.4em]">Volume Analysis (Qty)</h3>
                </div>
                @livewire(\App\Filament\Widgets\BookingCountChart::class, ['filters' => $this->filters])
            </div>
        </div>

        {{-- 3. TOP HOTELS TABLE --}}
        <div class="p-10 bg-white rounded-[3rem] border border-slate-100 shadow-[0_15px_40px_-15px_rgba(0,0,0,0.05)] transition-all hover:shadow-lg">
            <div class="flex items-center gap-3 mb-8 px-2">
                <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
                <h3 class="text-xs font-black uppercase italic text-slate-400 tracking-[0.4em]">Top Selling Properties</h3>
            </div>
            @livewire(\App\Filament\Widgets\TopHotelsTable::class, ['filters' => $this->filters])
        </div>

    </div>
</x-filament-panels::page>
