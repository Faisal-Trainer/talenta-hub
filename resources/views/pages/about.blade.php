<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tentang Bangsal') }}
        </h2>
    </x-slot>

    <div class="relative min-h-screen py-12 overflow-hidden">
        <!-- Background Orbs for Glassmorphism Context -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-600/30 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-amber-500/30 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/2 w-96 h-96 bg-pink-600/30 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <!-- Hero Section -->
            <div class="mb-12 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-purple-600 to-amber-500 dark:from-purple-400 dark:to-amber-300 drop-shadow-sm mb-6">
                    Membangun Ekosistem Digital<br/>yang Berkelanjutan
                </h1>
                <p class="text-lg text-gray-700 dark:text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                    Bangsal bukan sekadar marketplace biasa. Kami merupakan ekosistem yang dirancang dengan mekanisme 
                    <span class="font-semibold text-purple-600 dark:text-purple-400">gamifikasi revolusioner</span> untuk menghubungkan talenta terbaik dengan UMKM yang ingin berkembang pesat.
                </p>
            </div>

            <!-- The Three Layers Value Proposition -->
            <div class="mb-16">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Tiga Lapis Nilai Bangsal</h2>
                    <p class="text-gray-600 dark:text-gray-400">Kami memisahkan antara reputasi, poin internal, dan pendapatan finansial murni.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Layer 1: EXP -->
                    <div class="group relative p-px rounded-2xl bg-linear-to-br from-purple-500/40 to-transparent hover:from-purple-500/60 transition-all duration-300 shadow-border">
                        <div class="h-full bg-white/60 dark:bg-gray-900/60 backdrop-blur-xl rounded-2xl p-8 border border-white/20 dark:border-gray-800/50">
                            <div class="w-14 h-14 bg-linear-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Reputation / EXP</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                                Pengalaman dan reputasi. Talenta dan UMKM naik level dengan menyelesaikan proyek. Semakin tinggi level Anda, semakin besar visibilitas dan peluang untuk mendapatkan proyek eksklusif.
                            </p>
                        </div>
                    </div>

                    <!-- Layer 2: Merit -->
                    <div class="group relative p-px rounded-2xl bg-linear-to-br from-amber-500/40 to-transparent hover:from-amber-500/60 transition-all duration-300 shadow-border">
                        <div class="h-full bg-white/60 dark:bg-gray-900/60 backdrop-blur-xl rounded-2xl p-8 border border-white/20 dark:border-gray-800/50">
                            <div class="w-14 h-14 bg-linear-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Merit Points</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                                Poin loyalti ekosistem internal kami. Digunakan untuk membeli job boosts, membuka akses fitur premium, atau ditukar dengan reward khusus di dalam platform.
                            </p>
                        </div>
                    </div>

                    <!-- Layer 3: Cash -->
                    <div class="group relative p-px rounded-2xl bg-linear-to-br from-emerald-500/40 to-transparent hover:from-emerald-500/60 transition-all duration-300 shadow-border">
                        <div class="h-full bg-white/60 dark:bg-gray-900/60 backdrop-blur-xl rounded-2xl p-8 border border-white/20 dark:border-gray-800/50">
                            <div class="w-14 h-14 bg-linear-to-br from-emerald-400 to-teal-600 rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Cash Balance</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                                Pendapatan finansial di dunia nyata. Hasil jerih payah yang bersih, aman, dan dapat ditarik kapan saja ke rekening bank Anda. Tidak dicampur adukkan dengan poin internal.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Sides Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
                <!-- Untuk Talenta -->
                <div class="relative overflow-hidden rounded-3xl bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/30 dark:border-gray-700/50 p-10 group transition-all duration-500 hover:-translate-y-2">
                    <div class="absolute top-0 right-0 p-8 opacity-10 transform translate-x-1/4 -translate-y-1/4 group-hover:scale-110 transition-transform duration-700">
                        <svg class="w-48 h-48 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <span class="inline-block py-1 px-3 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-semibold tracking-wider mb-4">UNTUK TALENTA</span>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Wujudkan Potensi Terbaikmu</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            Kerjakan proyek-proyek menarik dari UMKM terkurasi. Bangun portofoliomu, tingkatkan EXP untuk membuka badge keahlian, dan dapatkan kompensasi finansial yang sesuai dengan dedikasimu. Sistem gamifikasi kami membuat setiap pekerjaan terasa berharga.
                        </p>
                        <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                            <li class="flex items-center"><svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Pembayaran aman dan transparan (Safe Escrow)</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Gamifikasi profil dengan badge kompetensi</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Lingkungan kerja digital yang adaptif</li>
                        </ul>
                    </div>
                </div>

                <!-- Untuk UMKM -->
                <div class="relative overflow-hidden rounded-3xl bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border border-white/30 dark:border-gray-700/50 p-10 group transition-all duration-500 hover:-translate-y-2">
                    <div class="absolute bottom-0 right-0 p-8 opacity-10 transform translate-x-1/4 translate-y-1/4 group-hover:scale-110 transition-transform duration-700">
                        <svg class="w-48 h-48 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z" />
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <span class="inline-block py-1 px-3 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-sm font-semibold tracking-wider mb-4">UNTUK UMKM</span>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Akselerasi Bisnismu</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            Temukan talenta spesialis untuk mentransformasi visimu menjadi realitas. Posting proyek, bayar sesuai milestone dengan sistem escrow, dan bangun tim on-demand tanpa komitmen jangka panjang.
                        </p>
                        <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                            <li class="flex items-center"><svg class="w-5 h-5 text-amber-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Akses ke talenta terkurasi dan berkualitas</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-amber-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Manajemen proyek yang efisien dan transparan</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-amber-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Meminimalisir budget overhead karyawan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center bg-(--color-primary-950) rounded-3xl p-12 shadow-2xl relative overflow-hidden">
                <!-- Add the gradient and pattern -->
                <div class="absolute inset-0 bg-linear-to-r from-(--color-primary-800) to-(--color-primary-600) opacity-90"></div>
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4IiBoZWlnaHQ9IjgiPgo8cmVjdCB3aWR0aD0iOCIgaGVpZ2h0PSI4IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiLz4KPC9zdmc+')] opacity-20 mask-image-gradient"></div>
                
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold text-white mb-6">Siap untuk Bergabung dengan Revolusi Ini?</h2>
                    <p class="text-purple-100 mb-8 max-w-2xl mx-auto text-lg">
                        Mulai perjalananmu hari ini, jadilah bagian dari ekosistem Bangsal dan majukan industri bersama-sama.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-3 text-base font-semibold text-(--color-primary-950) bg-white rounded-xl shadow-lg hover:bg-gray-50 hover:scale-105 transition-all duration-300">
                            Masuk Dashboard
                        </a>
                        <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white bg-white/10 border border-white/30 rounded-xl hover:bg-white/20 hover:scale-105 transition-all duration-300 backdrop-blur-sm">
                            Halaman Utama
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Custom Style for Blob Animation -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        .mask-image-gradient {
            mask-image: radial-gradient(white, black);
            -webkit-mask-image: -webkit-radial-gradient(white, transparent);
        }
    </style>
</x-app-layout>