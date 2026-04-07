<div class="space-y-8">
    <!-- Filter Bar -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/60 p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Search -->
            <div class="col-span-1 md:col-span-2">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Cari Proyek</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" wire:model.live.debounce.300ms="search" class="w-full pl-12 pr-4 py-3.5 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-indigo-500 transition shadow-inner font-bold text-sm" placeholder="Ketik judul atau deskripsi...">
                </div>
            </div>

            <!-- Category -->
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kategori</label>
                <select wire:model.live="category" class="w-full px-4 py-3.5 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-indigo-500 transition shadow-inner font-bold text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price Range -->
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Rentang Harga (Rp)</label>
                <div class="flex gap-2 items-center">
                    <input type="number" wire:model.live.debounce.500ms="minPrice" placeholder="Min" class="w-1/2 px-3 py-3 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-indigo-500 transition text-[10px] font-bold">
                    <span class="text-gray-300">-</span>
                    <input type="number" wire:model.live.debounce.500ms="maxPrice" placeholder="Max" class="w-1/2 px-3 py-3 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-indigo-500 transition text-[10px] font-bold">
                </div>
            </div>
        </div>
    </div>

    <!-- Project List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $p)
            <div class="bg-white hover:bg-indigo-50 transition-all duration-300 p-8 rounded-[2.5rem] shadow-lg border border-gray-100 group relative overflow-hidden flex flex-col h-full transform hover:-translate-y-2">
                <div class="absolute top-0 right-0 p-6 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition translate-x-4 group-hover:translate-x-0">
                   <span class="bg-white/80 backdrop-blur-md text-gray-900 p-2 rounded-xl shadow-sm text-xs font-black">Detail</span>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100">{{ $p->category ?? 'General' }}</span>
                        <span class="text-[10px] font-bold text-gray-400 italic">Hiring Now</span>
                    </div>
                    <h4 class="font-black text-gray-900 text-xl leading-tight group-hover:text-indigo-600 transition">{{ $p->title }}</h4>
                    <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $p->umkm?->umkmProfile?->brand_name ?? 'UMKM Partner' }}</p>
                </div>

                <p class="text-gray-500 text-sm line-clamp-3 mb-8 font-medium leading-relaxed">{{ $p->description }}</p>

                <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Reward</p>
                        <p class="text-xl font-black text-emerald-600">Rp{{ number_format($p->reward_cash) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Merit</p>
                        <p class="text-lg font-black text-purple-600">+{{ $p->reward_merit }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-2">
                    <button class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition shadow-xl transform active:scale-95 text-xs uppercase tracking-widest">
                        Lamar Sekarang
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-dashed border-gray-200">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-gray-400 font-black text-lg">Tidak ada proyek yang sesuai kriteria.</p>
                <button wire:click="resetFilters" class="mt-4 text-indigo-600 font-bold hover:underline text-sm">Hapus Semua Filter</button>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $projects->links() }}
    </div>
</div>
