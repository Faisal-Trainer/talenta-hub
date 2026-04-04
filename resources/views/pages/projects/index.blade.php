<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Explore Projects') }}
            </h2>
            @if (auth()->check() && auth()->user()->hasRole('umkm'))
                <div class="mt-4 md:mt-0">
                    <a href="#"
                        class="inline-flex items-center px-4 py-2 bg-(--color-primary-600) hover:bg-(--color-primary-500) text-white text-sm font-medium rounded-xl shadow-lg shadow-purple-500/30 transition-all duration-300 transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Posting Proyek Baru
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="relative min-h-screen py-10 overflow-hidden">
        <!-- Background Orbs -->
        <div
            class="absolute top-0 right-1/3 w-80 h-80 bg-purple-600/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse">
        </div>
        <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-amber-500/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"
            style="animation-delay: 2s;"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            <!-- Filter Bar -->
            <div
                class="mb-10 bg-white/60 dark:bg-gray-900/60 backdrop-blur-xl border border-white/40 dark:border-gray-700/50 rounded-2xl p-4 shadow-lg flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                        class="block w-full pl-10 pr-3 py-3 border-none bg-white/50 dark:bg-gray-800/50 rounded-xl focus:ring-2 focus:ring-purple-500 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 transition-colors"
                        placeholder="Cari misi, keahlian, atau nama UMKM...">
                </div>
                <div class="flex gap-4">
                    <select
                        class="block w-full py-3 pl-4 pr-10 border-none bg-white/50 dark:bg-gray-800/50 rounded-xl focus:ring-2 focus:ring-purple-500 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <option value="tech">Teknologi & IT</option>
                        <option value="design">Desain Grafis</option>
                        <option value="writing">Penulisan</option>
                        <option value="marketing">Pemasaran</option>
                    </select>
                    <select
                        class="block w-full py-3 pl-4 pr-10 border-none bg-white/50 dark:bg-gray-800/50 rounded-xl focus:ring-2 focus:ring-purple-500 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 cursor-pointer">
                        <option value="latest">Terbaru</option>
                        <option value="reward_cash">Reward Cash Tertinggi</option>
                        <option value="reward_merit">Merit Terbanyak</option>
                    </select>
                </div>
            </div>

            <!-- Projects Grid -->
            @if ($projects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        <div
                            class="group flex flex-col bg-white/40 dark:bg-gray-800/40 backdrop-blur-md rounded-3xl border border-white/30 dark:border-gray-700/50 shadow-md hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-500 hover:-translate-y-2 overflow-hidden">

                            <!-- Card Header (UMKM Info & Post Time) -->
                            <div
                                class="p-6 border-b border-white/20 dark:border-gray-700/30 flex justify-between items-center">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-linear-to-tr from-purple-500 to-amber-400 p-[2px]">
                                        <img src="{{ $project->umkm->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($project->umkm->name) }}"
                                            alt="{{ $project->umkm->name }}"
                                            class="w-full h-full rounded-full object-cover bg-white dark:bg-gray-900">
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $project->umkm->name ?? 'UMKM Anonim' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $project->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                    Dibutuhkan
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 grow">
                                <h3
                                    class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">
                                    {{ $project->title }}
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-3 mb-4">
                                    {{ $project->description }}
                                </p>
                            </div>

                            <!-- Rewards Section (The gamified part) -->
                            <div
                                class="px-6 py-4 bg-gray-50/50 dark:bg-gray-900/30 mt-auto flex items-center justify-between border-t border-white/20 dark:border-gray-700/30">
                                <div class="flex flex-col space-y-2">
                                    <!-- Cash Reward -->
                                    <div class="flex items-center text-emerald-600 dark:text-emerald-400 font-bold">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Rp {{ number_format($project->reward_cash, 0, ',', '.') }}
                                    </div>
                                    <!-- Merit Points -->
                                    <div class="flex items-center text-amber-500 dark:text-amber-400 font-bold text-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                        +{{ $project->reward_merit }} Merit
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Pelamar</p>
                                    <p class="font-semibold text-gray-900 dark:text-gray-200">
                                        {{ $project->applications ? $project->applications->count() : 0 }} <span
                                            class="text-xs text-gray-500 font-normal">orang</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="p-4">
                                <a href="#"
                                    class="block w-full text-center px-4 py-3 bg-(--color-primary-600) hover:bg-(--color-primary-500) text-white font-medium rounded-xl transition-all duration-300">
                                    Lihat Misi
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $projects->links() }}
                </div>
            @else
                <div
                    class="text-center py-20 bg-white/30 dark:bg-gray-800/30 backdrop-blur-md rounded-3xl border border-white/20 dark:border-gray-700/50 shadow-sm">
                    <div
                        class="w-24 h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum ada misi yang tersedia</h3>
                    <p class="text-gray-600 dark:text-gray-400">Saat ini UMKM belum mempublikasikan proyek apapun. Coba
                        lagi nanti!</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
