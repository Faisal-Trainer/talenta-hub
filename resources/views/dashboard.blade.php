<x-app-layout>

    @section('title', 'Faisal Yusra | Web Developer & Digital Consultant Bukittinggi')
    @section('meta_description',
        'Jasa web development & digital consulting untuk UMKM. Membangun solusi digital yang
        relevan dan berkelanjutan. Konsultasi gratis!')
    @section('meta_keywords', 'web developer Bukittinggi,web app,digital consultant UMKM, jasa website, talent')
    @section('canonical', url()->current())
    <meta name="author" content="Muhammad Faisal Alyusra">
    <meta name="robots" content="index, follow">

    {{-- OPEN GRAPH --}}
    <meta property="og:type" content="website">
    @section('og_title', 'Faisal Yusra | Web Developer & Digital Consultant Bukittinggi')
    @section('og_description',
        'Jasa web development & digital consulting untuk UMKM. Membangun solusi digital yang
        relevan dan berkelanjutan. Konsultasi gratis')
    @section('og_image', asset('img/profile.webp'))
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="800">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Faisal Yusra">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image">
    @section('twitter_title', 'landing page — faisal yursa')
    @section('twitter_description', 'Landing Page')
    @section('twitter_image', asset('img/profile.webp'))

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('about') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-linear-to-br from-indigo-50 to-purple-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profil Singkat & Status -->
            <div
                class="bg-white/70 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-3xl border border-white/50 p-8 flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="{{ $user->profile_photo_url }}" alt="Avatar"
                        class="h-20 w-20 rounded-full object-cover border-4 border-purple-200 shadow-md">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">{{ $user->name }}
                            @if ($user->hasRole('admin'))
                                <span
                                    class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full uppercase ml-2">Admin</span>
                            @endif
                            @if ($user->hasRole('umkm'))
                                <span
                                    class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full uppercase ml-2">UMKM</span>
                            @endif
                            @if ($user->hasRole('talent'))
                                <span
                                    class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full uppercase ml-2">Talent</span>
                            @endif
                        </h3>
                        <p class="text-gray-600 font-medium">
                            @if ($user->hasRole('talent'))
                                {{ $user->talentProfile?->headline ?? 'Freelancer Kreatif' }}
                            @endif
                            @if ($user->hasRole('umkm'))
                                {{ $user->umkmProfile?->brand_name ?? 'Pelaku Usaha' }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="text-right flex space-x-6">
                    <div class="text-center bg-white/50 px-6 py-3 rounded-2xl shadow-xs border border-white/60">
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Level</p>
                        <p class="text-2xl font-black text-gray-800">{{ $user->level }}</p>
                    </div>
                    <div class="text-center bg-white/50 px-6 py-3 rounded-2xl shadow-xs border border-white/60">
                        <p class="text-sm text-purple-500 font-semibold uppercase tracking-wider">Reputasi (EXP)</p>
                        <p class="text-2xl font-black text-purple-700">{{ number_format($user->exp) }}</p>
                    </div>
                </div>
            </div>

            <!-- Wallets Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Merit Wallet -->
                <div
                    class="bg-linear-to-r from-indigo-500 to-purple-600 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden transform transition hover:-translate-y-1">
                    <div
                        class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 mix-blend-overlay">
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-3">
                            <span class="p-2 bg-white/20 rounded-lg backdrop-blur-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </span>
                            <h4 class="text-lg font-semibold tracking-wide">Merit Point</h4>
                        </div>
                        <a href="#"
                            class="text-sm bg-white/20 hover:bg-white/30 backdrop-blur-md py-1.5 px-4 rounded-full transition">Riwayat</a>
                    </div>
                    <p class="text-4xl font-black tracking-tight mb-1">{{ number_format($user->merit_balance) }} <span
                            class="text-xl font-medium text-purple-200">PTS</span></p>
                    <p class="text-sm text-purple-200 mt-2 opacity-90">Gunakan untuk claim benefit & boost profil.</p>
                </div>

                <!-- Cash Wallet -->
                <div
                    class="bg-linear-to-r from-emerald-400 to-teal-500 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden transform transition hover:-translate-y-1">
                    <div
                        class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 mix-blend-overlay">
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-3">
                            <span class="p-2 bg-white/20 rounded-lg backdrop-blur-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </span>
                            <h4 class="text-lg font-semibold tracking-wide">Saldo Rupiah</h4>
                        </div>
                        <a href="#"
                            class="text-sm bg-white/20 hover:bg-white/30 backdrop-blur-md py-1.5 px-4 rounded-full transition">Tarik
                            Dana</a>
                    </div>
                    <p class="text-4xl font-black tracking-tight mb-1">Rp
                        {{ number_format($user->cash_balance, 0, ',', '.') }}</p>
                    <p class="text-sm text-teal-100 mt-2 opacity-90">Hasil pembayaran project & payout.</p>
                </div>
            </div>

            <!-- Content Area Based on Role -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Main Panel -->
                <div class="col-span-1 lg:col-span-2 space-y-6">
                    @if ($user->hasRole('umkm'))
                        <!-- UMKM Panel: Active Projects -->
                        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-gray-800">Project Saya</h3>
                                @can('create-projects')
                                    <a href="{{ route('projects.create') }}"
                                        class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-xl transition shadow-md">
                                        Buat Lowongan
                                    </a>
                                @endcan
                            </div>

                            @forelse($projects as $project)
                                <div class="group border-b border-gray-100 last:border-0 pb-4 mb-4 last:pb-0 last:mb-0">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4
                                                class="font-semibold text-gray-900 group-hover:text-indigo-600 transition">
                                                {{ $project->title }}</h4>
                                            <div class="flex space-x-3 text-xs text-gray-500 mt-2">
                                                <span
                                                    class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full">{{ ucfirst($project->status) }}</span>
                                                <span>Rp {{ number_format($project->reward_cash, 0, ',', '.') }}</span>
                                                <span class="text-purple-600">+{{ $project->reward_merit }}
                                                    Merit</span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span
                                                class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $project->applications_count }}
                                                Pelamar</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 italic text-center py-4">Belum ada project. Mulai buat lowongan
                                    sekarang.</p>
                            @endforelse
                        </div>
                    @endif

                    @if ($user->hasRole('talent'))
                        <!-- Talent Panel: Job Recommendations -->
                        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-gray-800">Peluang Aktif (Job Recommendation)</h3>
                                <a href="#" class="text-sm text-indigo-600 hover:underline">Lihat Semua</a>
                            </div>

                            @forelse($projects as $project)
                                <div
                                    class="bg-white hover:bg-indigo-50 transition p-5 rounded-2xl shadow-xs border border-gray-100 mb-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="text-xs text-indigo-600 font-semibold mb-1">
                                                {{ $project->umkm?->umkmProfile?->brand_name ?? 'UMKM' }}</p>
                                            <h4 class="font-bold text-gray-900 text-lg mb-2">{{ $project->title }}</h4>
                                            <p class="text-sm text-gray-600 line-clamp-2 mb-3">
                                                {{ $project->description }}</p>

                                            <div class="flex space-x-3 text-sm">
                                                <span
                                                    class="text-emerald-600 font-semibold bg-emerald-50 px-2 py-1 rounded-md">Rp
                                                    {{ number_format($project->reward_cash, 0, ',', '.') }}</span>
                                                <span
                                                    class="text-purple-600 font-semibold bg-purple-50 px-2 py-1 rounded-md">+{{ $project->reward_merit }}
                                                    Merit Misi</span>
                                            </div>
                                        </div>
                                        <button
                                            class="bg-gray-900 text-white hover:bg-gray-800 px-4 py-2 rounded-xl text-sm font-medium transition whitespace-nowrap">Apply</button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 italic py-4">Belum ada lowongan baru saat ini.</p>
                            @endforelse
                        </div>

                        <!-- My Applications (Talent Only) -->
                        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-6">Status Lamaranmu</h3>
                            @forelse($myApplications as $app)
                                <div
                                    class="flex items-center justify-between border-b border-gray-100 last:border-0 pb-3 mb-3 last:pb-0 last:mb-0">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $app->project->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $app->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span
                                        class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-100 text-blue-700">{{ ucfirst($app->status) }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-gray-500">Kamu belum melamar project apapun.</p>
                            @endforelse
                        </div>
                    @endif
                    @if ($user->hasRole('admin'))
                        <!-- Admin Panel: Platform Statistics -->
                        <div
                            class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-lg border border-purple-500/20 p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-gray-800">Statistik Platform</h3>
                                <div>
                                    @can('approve-projects')
                                        <a href="{{ route('admin.projects.pending') }}"
                                            class="text-sm bg-rose-600 hover:bg-rose-700 text-white py-2 px-4 rounded-xl transition shadow-md mr-2">
                                            Moderasi Project
                                        </a>
                                    @endcan
                                    <button
                                        class="text-sm bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-xl transition shadow-md">
                                        Rule Engine
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100 text-center">
                                    <p class="text-xs font-semibold text-indigo-500 uppercase">Total User</p>
                                    <p class="text-2xl font-black text-indigo-900">{{ \App\Models\User::count() }}</p>
                                </div>
                                <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-center">
                                    <p class="text-xs font-semibold text-emerald-500 uppercase">Projects</p>
                                    <p class="text-2xl font-black text-emerald-900">{{ \App\Models\Project::count() }}
                                    </p>
                                </div>
                                <div class="p-4 bg-purple-50 rounded-2xl border border-purple-100 text-center">
                                    <p class="text-xs font-semibold text-purple-500 uppercase">Merit Global</p>
                                    <p class="text-xl font-black text-purple-900">
                                        {{ number_format(\App\Models\Wallet::where('type', 'merit')->sum('balance')) }}
                                    </p>
                                </div>
                                <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 text-center">
                                    <p class="text-xs font-semibold text-rose-500 uppercase">Total Payouts</p>
                                    <p class="text-xl font-black text-rose-900">Pending</p>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-6">
                                <h4 class="font-bold text-gray-800 mb-4">Aktivitas Terbaru</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3 text-sm text-gray-600">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span>Andi Susanto menyelesaikan project "Desain Packaging".</span>
                                        <span class="text-xs text-gray-400 ml-auto">Baru saja</span>
                                    </div>
                                    <div class="flex items-center space-x-3 text-sm text-gray-600">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                        <span>Kopi Senja mempublikasikan project "Foto Produk Kopi".</span>
                                        <span class="text-xs text-gray-400 ml-auto">2 jam lalu</span>
                                    </div>
                                    <div class="flex items-center space-x-3 text-sm text-gray-600">
                                        <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                                        <span>Rina Melati menukarkan 500 Merit untuk Profil Unggulan.</span>
                                        <span class="text-xs text-gray-400 ml-auto">Kemarin</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Right Sidebar (Benefits & Rankings) -->
                <div class="col-span-1 space-y-6">
                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Benefit Marketplace</h3>
                        <p class="text-xs text-gray-500 mb-6">Tukar Merit dengan benefit eksklusif platform.</p>

                        <div class="space-y-4">
                            @forelse($benefits as $benefit)
                            <div
                                class="bg-linear-to-br from-gray-50 to-white p-4 rounded-2xl border border-gray-100 hover:shadow-md transition">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h5 class="font-bold text-gray-800 text-sm">{{ $benefit->name }}</h5>
                                </div>
                                <p class="text-xs text-gray-500 mb-3">{{ $benefit->description }}</p>
                                <button
                                    class="w-full text-center text-sm font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 py-2 rounded-xl transition flex justify-center items-center gap-2">
                                    Tukar {{ $benefit->cost_merit }} Merit
                                </button>
                            </div>
                            @empty
                            <p class="text-xs text-gray-500 italic text-center py-4">Belum ada benefit yang tersedia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
