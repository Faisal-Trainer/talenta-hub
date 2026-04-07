<div class="space-y-10">
    <!-- Header Toko -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10">
            <h2 class="text-3xl font-black mb-2 flex items-center gap-2">
                <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Merit Benefit Store
            </h2>
            <p class="text-indigo-100 opacity-90 max-w-lg">Tukarkan Merit Point Anda untuk mendapatkan fitur unggulan dan percepat karir/bisnis Anda di Bangsal.</p>
        </div>
        <!-- Decorative Circle -->
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    @if(session()->has('success'))
        <div class="p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 font-bold animate-bounce text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 bg-rose-100 text-rose-700 rounded-2xl border border-rose-200 font-bold text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- Daftar Benefit -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($benefits as $benefit)
            <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100 flex flex-col justify-between hover:shadow-xl transition transform hover:-translate-y-1">
                <div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 font-black">
                        @if($benefit->type === 'boost') 🚀 @elseif($benefit->type === 'featured') ⭐ @else 🎁 @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $benefit->name }}</h3>
                    <p class="text-sm text-gray-500 mb-6 line-clamp-3">{{ $benefit->description }}</p>
                </div>
                
                <div class="mt-4 pt-6 border-t border-gray-50">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-black text-indigo-600">{{ number_format($benefit->cost_merit) }} <span class="text-xs font-bold text-gray-400">PTS</span></span>
                        <span class="text-xs font-bold px-3 py-1 bg-gray-100 text-gray-500 rounded-full uppercase">{{ $benefit->type }}</span>
                    </div>
                    <button wire:click="buyBenefit({{ $benefit->id }})" wire:loading.attr="disabled" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-2xl transition shadow-md disabled:opacity-50">
                        <span wire:loading.remove wire:target="buyBenefit({{ $benefit->id }})">Tukarkan Sekarang</span>
                        <span wire:loading wire:target="buyBenefit({{ $benefit->id }})">Memproses...</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-medium">Belum ada benefit yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Koleksi Saya -->
    @if($myClaims->isNotEmpty())
    <div class="mt-16 bg-white/80 backdrop-blur-xl rounded-3xl p-8 border border-white/60 shadow-lg">
        <h3 class="text-2xl font-black text-gray-800 mb-6">Benefit Aktif Saya</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($myClaims as $claim)
            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="text-xl">@if($claim->benefit->type === 'boost') 🚀 @else ⭐ @endif</div>
                    <div>
                        <h4 class="font-bold text-gray-900 leading-tight">{{ $claim->benefit->name }}</h4>
                        <span class="text-[10px] font-black uppercase tracking-widest @if($claim->status === 'active') text-emerald-600 @else text-gray-400 @endif">{{ $claim->status }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
