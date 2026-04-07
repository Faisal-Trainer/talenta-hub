<div>
    @php
        $user = auth()->user();
        $isUmkm = $user->hasRole('umkm') && $user->id == $project->umkm_id;
        $isTalent = $user->hasRole('talent') && $user->id == $project->talent_id;
    @endphp

    <div class="flex flex-wrap gap-2">
        <!-- UMKM Actions -->
        @if($isUmkm)
            @if($project->status == 'in progress')
                <button wire:click="finishProject" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-xl text-xs transition shadow-md">
                    Selesaikan Proyek
                </button>
            @elseif($project->status == 'pending review' || $project->status == 'revision_requested')
                <button wire:click="acceptAndPayout" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-xl text-xs transition shadow-md">
                    Selesai & Bayar Talent
                </button>
                <button @click="$wire.showRevisionModal = true" class="bg-amber-100 hover:bg-amber-200 text-amber-700 font-bold py-2 px-4 rounded-xl text-xs transition border border-amber-200">
                    Minta Revisi
                </button>
            @endif
        @endif

        <!-- Talent Actions -->
        @if($isTalent)
            @if($project->status == 'revision_requested')
                <button wire:confirm="Apakah Anda yakin ingin menolak revisi? Proyek akan dilepas dan Anda tidak akan mendapatkan bayaran." wire:click="refuseRevision" class="bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-2 px-4 rounded-xl text-xs transition border border-rose-200">
                    Tolak Revisi & Lepas Proyek
                </button>
                <div class="bg-amber-50 text-amber-600 px-3 py-2 rounded-lg text-[10px] font-bold border border-amber-100 uppercase animate-pulse">
                    UMKM Meminta Revisi
                </div>
            @endif
        @endif

        <!-- Escrow Badge -->
        @if($project->escrow_amount > 0)
            <div class="bg-emerald-50 text-emerald-600 px-3 py-2 rounded-xl text-[10px] font-bold border border-emerald-100 flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
                DANA DI ESCROW: Rp{{ number_format($project->escrow_amount) }}
            </div>
        @endif
    </div>

    <!-- Revision Modal -->
    <div x-data="{ open: @entangle('showRevisionModal') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900 opacity-75 backdrop-blur-sm" @click="open = false"></div>
            <div class="bg-white rounded-3xl p-8 max-w-lg w-full relative z-10 shadow-2xl border border-gray-100">
                <h3 class="text-xl font-black mb-4">Minta Revisi</h3>
                <p class="text-gray-500 text-sm mb-6 font-medium">Jelaskan apa yang perlu diperbaiki oleh Talent. Talent berhak menolak jika revisi terlalu banyak.</p>
                
                <textarea wire:model="revisionNote" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm focus:ring-amber-500 mb-6" rows="4" placeholder="Detail revisi..."></textarea>
                
                <div class="grid grid-cols-2 gap-4">
                    <button @click="open = false" class="bg-gray-100 text-gray-500 font-bold py-3 rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button wire:click="requestRevision" class="bg-amber-500 text-white font-bold py-3 rounded-xl hover:bg-amber-600 transition shadow-lg">Kirim Revisi</button>
                </div>
            </div>
        </div>
    </div>
</div>
