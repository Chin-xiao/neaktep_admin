<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="text-sm font-medium text-gray-500 italic">Total Listings</div>
            <div class="text-3xl font-bold text-primary-600">{{ $totalHotels }}</div>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="text-sm font-medium text-gray-500 italic">Popular Status</div>
            <div class="text-3xl font-bold text-success-600">{{ $popularCount }}</div>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="text-sm font-medium text-gray-500 italic">Best Today 🔥</div>
            <div class="text-3xl font-bold text-orange-500">{{ $bestTodayCount }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div class="p-4 flex items-center justify-center">
                <button wire:click="sendNotification" class="w-full py-4 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold transition shadow-lg shadow-primary-200">
                    🚀 Push Update to App
                </button>
            </div>

            <h3 class="text-xl font-bold px-2">App Content Management</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ App\Filament\Resources\HotelResource::getUrl('create') }}" class="p-8 bg-white dark:bg-gray-800 rounded-3xl border-2 border-dashed border-gray-300 dark:border-gray-700 flex flex-col items-center hover:border-primary-500 transition group">
                    <div class="w-12 h-12 bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center group-hover:bg-primary-50">
                        <x-heroicon-o-plus class="w-6 h-6 text-gray-400 group-hover:text-primary-600" />
                    </div>
                    <span class="mt-2 font-medium text-gray-600 dark:text-gray-300">Add New Hotel</span>
                </a>

                <div class="p-8 rounded-3xl text-white shadow-xl" style="background: linear-gradient(to bottom right, #6366f1, #9333ea);">
                    <x-heroicon-s-sparkles class="w-8 h-8 opacity-50" />
                    <p class="mt-4 font-bold text-lg text-white">AI Price Optimizer</p>
                    <p class="text-sm text-white/80">Auto-adjust rates based on Phnom Penh demand.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 flex justify-center sticky top-4">
            <div class="relative w-72 h-150 bg-black rounded-[3rem] p-3 shadow-2xl border-8 border-gray-900">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-28 h-7 bg-black rounded-b-3xl z-30"></div>

                <div class="w-full h-full bg-white rounded-[2.2rem] overflow-hidden flex flex-col">
                    <div class="pt-12 px-4 pb-2 flex justify-between items-center border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center"><x-heroicon-o-chevron-left class="w-5 h-5 text-gray-800" /></div>
                        <span class="font-bold text-gray-800 text-sm italic">Search</span>
                        <div class="relative w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                            <x-heroicon-o-bell class="w-5 h-5 text-gray-800" />
                            <div class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border border-white"></div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto bg-gray-50/50 px-4 py-4 space-y-4">
                        <div class="h-10 bg-white border border-gray-200 rounded-xl w-full flex items-center px-3 gap-2">
                             <x-heroicon-o-magnifying-glass class="w-4 h-4 text-gray-400" />
                             <div class="h-2 bg-gray-100 rounded w-1/2"></div>
                        </div>

                        <p class="text-[10px] uppercase font-bold text-gray-400 italic">Live Mobile Preview</p>

                        @if(isset($latestHotel) && $latestHotel)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                @if($latestHotel->image_url)
                                    <img src="{{ $latestHotel->image_url }}" class="h-32 w-full object-cover">
                                @else
                                    <div class="h-32 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                                @endif
                                <div class="p-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="text-[12px] font-bold truncate pr-2">{{ $latestHotel->name }}</h4>
                                        <span class="text-[10px] font-bold text-primary-600">${{ number_format($latestHotel->price, 2) }}</span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 truncate">{{ $latestHotel->location }}</p>
                                </div>
                            </div>
                        @else
                            <div class="bg-white rounded-2xl p-8 text-center border border-dashed border-gray-300">
                                <p class="text-xs text-gray-400">No hotels added yet. Use the "Add New Hotel" button to start!</p>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-100 p-4 bg-white flex justify-around">
                        <x-heroicon-s-home class="w-6 h-6 text-primary-600" />
                        <x-heroicon-o-magnifying-glass class="w-6 h-6 text-gray-300" />
                        <x-heroicon-o-chat-bubble-left-right class="w-6 h-6 text-gray-300" />
                        <x-heroicon-o-user class="w-6 h-6 text-gray-300" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
