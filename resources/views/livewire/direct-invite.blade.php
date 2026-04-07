<div class="bg-indigo-50 border border-indigo-200 rounded-3xl p-6 shadow-xs">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
        Undang Kerjasama
    </h3>
    <p class="text-sm text-gray-600 mb-6">Ajukan proyek Anda langsung ke {{ $talent->name }}.</p>

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-emerald-100 text-emerald-700 rounded-xl border border-emerald-200 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="sendInvite" class="space-y-4">
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pilih Proyek Anda</label>
            <select wire:model="selectedProject" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500/50">
                <option value="">-- Pilih Proyek --</option>
                @foreach($projects as $p)
                    <option value="{{ $p->id }}">{{ $p->title }} ({{ ucfirst($p->status) }})</option>
                @endforeach
            </select>
            @error('selectedProject') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pesan Undangan</label>
            <textarea wire:model="message" rows="4" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500/50" placeholder="Jelaskan mengapa Anda tertarik bekerjasama..."></textarea>
            @error('message') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-lg transform hover:scale-105">
            Kirim Undangan Langsung
        </button>
    </form>
</div>
