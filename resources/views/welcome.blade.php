<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bangsal - Kolaborasi Talent & UMKM</title>

    {{-- SEO Primary --}}
    <meta name="description"
        content="Bangsal menghubungkan Talent freelance dan UMKM Indonesia untuk tumbuh bersama lewat kolaborasi nyata, sistem reputasi, dan pembayaran aman." />
    <meta name="keywords"
        content="platform freelance indonesia, kolaborasi talent UMKM, cari freelancer, cari proyek, bangsal, merit point, reputasi freelancer" />
    <meta name="author" content="Muhammad Faishal">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Bangsal — Kolaborasi Talent & UMKM Indonesia" />
    <meta property="og:description"
        content="Temukan kerjaan impianmu atau talent terbaik untuk bisnismu. Platform kolaborasi berbasis reputasi untuk freelancer dan UMKM Indonesia." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('img/loggo.webp') }}" />
    <meta property="og:site_name" content="Bangsal" />
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="800">
    <meta property="og:locale" content="id_ID">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Bangsal — Kolaborasi Talent & UMKM Indonesia" />
    <meta name="twitter:description"
        content="Temukan kerjaan impianmu atau talent terbaik untuk bisnismu. Platform kolaborasi berbasis reputasi untuk freelancer dan UMKM Indonesia." />
    <meta name="twitter:image" content="{{ asset('img/loggo.webp') }}" />

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('img/loggo.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }

        .bg-gradient-radial {
            background: radial-gradient(circle at center, #f5f3ff 0%, #e0e7ff 100%);
        }
    </style>
</head>

<body class="antialiased font-sans text-gray-900 bg-gradient-radial min-h-screen">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center">
                    <span
                        class="text-2xl font-bold bg-clip-text text-transparent bg-linear-to-r from-purple-600 to-indigo-600">Bangsal.</span>
                </div>
                <div class="flex items-center space-x-6">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="font-medium text-gray-600 hover:text-purple-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="font-medium text-gray-600 hover:text-purple-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 px-6 rounded-full transition shadow-lg shadow-purple-500/30">Daftar
                                    Sekarang</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div
                class="absolute -top-24 -left-24 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
            </div>
            <div
                class="absolute top-1/2 -right-24 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8">
                Bangsal membantu <span class="text-(--color-primary-900)">Talent</span> dan
                <span class="text-(--color-primary-900)">UMKM</span>
                tumbuh bersama.
            </h1>
            <p class="mt-4 text-xl text-(--color-accent-500) max-w-3xl mx-auto mb-10 leading-relaxed">
                Lewat kolaborasi, reputasi, dan peluang nyata. Temukan kerjaan impianmu atau talent terbaik untuk
                bisnismu.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="bg-(--color-primary-900) hover:bg-(--color-primary-700) text-(--color-primary-50) font-semibold py-4 px-8 rounded-full text-lg">
                    Gabung Ekosistem
                </a>
                <a href="#cara-kerja"
                    class="border-(--color-primary-900) border-2 hover:bg-(--color-primary-600) hover:border-(--color-primary-600) text-(--color-primary-900) hover:text-(--color-primary-50) font-semibold py-4 px-8 rounded-full transition shadow-border text-lg">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Value Proposition -->
    <div id="cara-kerja" class="py-24 relative z-10 bg-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">3 Pilar Utama Bangsal</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Reputation -->
                <div class="glass-card rounded-3xl p-10 transform transition hover:-translate-y-2">
                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">EXP / Reputation</h3>
                    <p class="text-gray-600">Simbol trust & kualitasmu. Dapatkan dari review bagus, penyelesaian proyek,
                        dan konsistensi. Semakin tinggi, semakin diakui.</p>
                </div>

                <!-- Merit -->
                <div class="glass-card rounded-3xl p-10 transform transition hover:-translate-y-2">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Merit Point</h3>
                    <p class="text-gray-600">Poin utilitas internal. Tukarkan meritmu untuk boost profil, diskon fee
                        platform, atau fitur prioritas. (Bukan alat pembayaran)</p>
                </div>

                <!-- Cash -->
                <div class="glass-card rounded-3xl p-10 transform transition hover:-translate-y-2">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Saldo Cash</h3>
                    <p class="text-gray-600">Pembayaran riil, aman, dan bisa ditarik kapan saja ke rekeningmu. Dompet
                        terpisah memastikan transparansi total.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="py-24 relative z-10 text-center">
        <h2 class="text-4xl font-bold mb-6">Siap mengambil langkah baru?</h2>
        <p class="text-xl text-gray-600 mb-10">Mulai temukan kolaborasi sehatmu hari ini.</p>
        <a href="{{ route('register') }}"
            class="bg-(--color-primary-900) hover:bg-(--color-primary-700) text-(--color-primary-50) font-semibold py-4 px-8 rounded-full text-lg">
            Buat Akun Sekarang
        </a>
    </div>

</body>

</html>
