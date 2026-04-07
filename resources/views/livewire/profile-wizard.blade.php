<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-8 mb-8" x-data="{ editing: false }">
    @if(!$isComplete || session()->has('editing'))
        <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-purple-100 rounded-2xl">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900">Lengkapi Profilmu & Dapatkan 50 Merit!</h3>
                <p class="text-gray-500">Profil yang lengkap meningkatkan kepercayaan UMKM dan peluang proyek.</p>
            </div>
        </div>

        <form wire:submit.prevent="saveProfile" class="space-y-6">
            @if($role === 'talent')
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Headline Profesional</label>
                    <input type="text" wire:model="headline" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50" placeholder="Contoh: Social Media Manager Berpengalaman">
                    @error('headline') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Bio Ringkas (Ceritakan keahlianmu)</label>
                    <textarea wire:model="bio" rows="4" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500/50" placeholder="Minimal 20 karakter..."></textarea>
                    @error('bio') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            @else
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nama Brand / Bisnis</label>
                    <input type="text" wire:model="brand_name" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500/50" placeholder="Contoh: Kopi Kenangan Senja">
                    @error('brand_name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Deskripsi Bisnis</label>
                    <textarea wire:model="business_description" rows="4" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500/50" placeholder="Ceritakan apa yang bisnis Anda lakukan..."></textarea>
                    @error('business_description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-gray-700">Lokasi / Kota</label>
                <input type="text" wire:model="location" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500/50" placeholder="Contoh: Bukittinggi, Sumatera Barat">
                @error('location') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-lg transform hover:scale-105">
                    Simpan Profil
                </button>
            </div>
        </form>
    @else
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-emerald-100 rounded-2xl text-emerald-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Profil Anda Sudah Lengkap!</h3>
                    <p class="text-gray-500">Selamat! Anda siap berkolaborasi di Bangsal.</p>
                </div>
            </div>
            <button @click="editing = !editing" class="text-sm font-semibold text-indigo-600 hover:underline">Edit Profil</button>
        </div>
        
        <div x-show="editing" class="mt-8 pt-8 border-t border-gray-100">
            <!-- (Form can be put here or just reuse the form logic by refreshing component) -->
            <p class="text-sm text-gray-500 italic">Silakan hubungi bantuan jika ingin mengubah data dasar lainnya.</p>
        </div>
    @endif

    @if (session()->has('success'))
        <div class="mt-4 bg-emerald-50 text-emerald-700 p-4 rounded-xl border border-emerald-100 font-bold">
            {{ session('success') }}
        </div>
    @endif
</div>
