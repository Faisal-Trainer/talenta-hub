<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Misi Harian</h3>
            <p class="text-xs text-gray-500">Kumpulkan Merit Point gratis setiap hari.</p>
        </div>
        @if($checkedInToday)
            <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold">Sudah Absen</span>
        @else
            <button wire:click="checkIn" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs px-4 py-2 rounded-xl transition shadow-md font-bold animate-bounce">
                Ambil {{ $meritAmount }} Merit
            </button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 text-emerald-700 text-xs p-3 rounded-xl border border-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-rose-50 text-rose-700 text-xs p-3 rounded-xl border border-rose-100">
            {{ session('error') }}
        </div>
    @endif
</div>
