<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Lowongan Project') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-linear-to-br from-indigo-50 to-purple-100 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-3xl border border-white/50 p-8">
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Project</label>
                        <input type="text" name="title" id="title" class="w-full rounded-xl border-gray-300 shadow-xs focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Contoh: Pembuatan Logo untuk Brand A">
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Kebutuhan</label>
                        <textarea name="description" id="description" rows="5" class="w-full rounded-xl border-gray-300 shadow-xs focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Jelaskan secara detail apa yang Anda butuhkan, syarat pengerjaan, dsb..."></textarea>
                    </div>

                    <div class="mb-6">
                        <label for="reward_cash" class="block text-sm font-semibold text-gray-700 mb-2">Reward/Budget (Rp) - Opsional</label>
                        <input type="number" name="reward_cash" id="reward_cash" class="w-full rounded-xl border-gray-300 shadow-xs focus:border-indigo-500 focus:ring-indigo-500" placeholder="Biarkan kosong jika hanya berbasis negosiasi">
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 mr-4 font-medium transition">Batal</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg transition transform hover:-translate-y-1">
                            Ajukan Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
