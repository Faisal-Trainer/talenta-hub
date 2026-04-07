<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
    <div class="bg-gray-50 border-b border-gray-100 px-8 py-6 flex justify-between items-center">
        <h3 class="text-xl font-black text-gray-900 border-l-4 border-emerald-500 pl-4">Manajemen Keuangan</h3>
        <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Simulasi Dana & Saldo</span>
    </div>

    <div class="p-8 space-y-6">
        @if(session()->has('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl font-bold animate-pulse text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($pendingTopups->count() > 0)
            <div class="space-y-4">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Permintaan Top-up Pending ({{ $pendingTopups->count() }})</h4>
                @foreach($pendingTopups as $topup)
                    <div class="bg-gray-50 border border-gray-100 p-6 rounded-3xl flex justify-between items-center hover:bg-emerald-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-900">{{ $topup->description }}</p>
                                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">{{ $topup->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <button wire:click="rejectTopUp({{ $topup->id }})" class="p-2.5 bg-white text-rose-500 border border-rose-100 rounded-xl hover:bg-rose-500 hover:text-white transition shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <button wire:click="approveTopUp({{ $topup->id }})" class="bg-emerald-600 text-white font-black py-2.5 px-6 rounded-xl hover:bg-emerald-700 transition shadow-lg text-xs uppercase">
                                Setujui
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-4 opacity-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <p class="font-bold text-sm">Tidak ada permintaan top-up yang perlu disetujui.</p>
            </div>
        @endif
    </div>
</div>
