<div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-lg border border-purple-500/20 p-8 mt-8">
    <h3 class="text-2xl font-black text-gray-800 mb-6 flex items-center gap-2">
        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0012 18.75c-1.03 0-1.9-.4-2.593-.912l-.547-.547z"></path></svg>
        Buat Rekomendasi Proyek (Opsi B)
    </h3>
    <p class="text-gray-600 mb-8">Gunakan form ini untuk menyarankan draf proyek kepada UMKM tertentu.</p>

    @if(session()->has('success'))
        <div class="mb-6 p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="createRecommendation" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Pilih UMKM Target</label>
                <select wire:model="umkm_id" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50">
                    <option value="">-- Pilih UMKM --</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}">{{ $umkm->name }} ({{ $umkm->umkmProfile->brand_name ?? 'N/A' }})</option>
                    @endforeach
                </select>
                @error('umkm_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Proyek</label>
                <input type="text" wire:model="title" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50" placeholder="Contoh: Optimasi SEO Website Toko">
                @error('title') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Draf (Dapat diedit UMKM)</label>
            <textarea wire:model="description" rows="5" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50" placeholder="Jelaskan rencana proyek yang disarankan..."></textarea>
            @error('description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Estimasi Reward (Cash)</label>
                <input type="number" wire:model="reward_cash" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50">
                @error('reward_cash') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Estimasi Reward (Merit)</label>
                <input type="number" wire:model="reward_merit" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50">
                @error('reward_merit') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-10 rounded-xl transition shadow-lg transform hover:scale-105">
                Kirim Rekomendasi
            </button>
        </div>
    </form>
</div>
