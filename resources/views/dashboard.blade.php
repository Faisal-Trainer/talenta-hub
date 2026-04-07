<x-app-layout>

    @section('title', 'Dashboard Bangsal | Kolaborasi Talent & UMKM Digital')
    @section('meta_description', 'Kelola kolaborasi proyek digital Anda di Bangsal. Platform terpercaya untuk UMKM mencari talent dan desainer profesional.')
    @section('og_title', 'Dashboard Bangsal | Hub Kolaborasi Digital')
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
            <livewire:profile-wizard />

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
                    class="bg-indigo-600 rounded-[2.5rem] p-8 shadow-xl text-white relative overflow-hidden transition hover:scale-105 duration-500">
                    <div
                        class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 mix-blend-overlay">
                    </div>
                    <div class="flex justify-between items-center mb-4" wire:poll.30s>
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
                    <livewire:merit-balance-display />
                    <p class="text-sm text-purple-200 mt-2 opacity-90">Gunakan untuk claim benefit & boost profil.</p>
                </div>

                <!-- Cash Wallet -->
                <div class="bg-linear-to-r from-emerald-400 to-teal-500 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden transform transition hover:-translate-y-1">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 mix-blend-overlay"></div>
                    <div class="flex justify-between items-center mb-4" wire:poll.30s>
                        <div class="flex items-center space-x-3">
                            <span class="p-2 bg-white/20 rounded-lg backdrop-blur-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <h4 class="text-lg font-semibold tracking-wide">Saldo Rupiah</h4>
                        </div>
                        <livewire:top-up-wallet />
                    </div>
                    <p class="text-4xl font-black tracking-tight mb-1">Rp {{ number_format($user->cash_balance, 0, ',', '.') }}</p>
                    <p class="text-sm text-teal-100 mt-2 opacity-90">Hasil pembayaran project & payout.</p>
                </div>
            </div>

            <!-- Content Area Based on Role -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Main Panel -->
                <div class="col-span-1 lg:col-span-2 space-y-6">
                    @if ($user->hasRole('umkm'))
                        <!-- UMKM Panel: Project Recommendations from Admin -->
                        @php
                            $recommendations = \App\Models\Project::where('umkm_id', $user->id)
                                ->where('is_recommendation', true)
                                ->where('status', 'draft')
                                ->get();
                        @endphp

                        @if($recommendations->isNotEmpty())
                        <div class="bg-indigo-50 border border-indigo-200 rounded-3xl p-6 mb-6 shadow-xs">
                            <h3 class="text-xl font-bold text-indigo-900 mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0012 18.75c-1.03 0-1.9-.4-2.593-.912l-.547-.547z"></path></svg>
                                Rekomendasi Proyek dari Admin
                            </h3>
                            <p class="text-sm text-indigo-700 mb-6">Admin menyarankan rencana proyek ini untuk bisnis Anda. Klik untuk meninjau & publikasikan.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($recommendations as $rec)
                                <div class="bg-white p-5 rounded-2xl border border-indigo-100 hover:shadow-md transition">
                                    <h4 class="font-bold text-gray-900 mb-2">{{ $rec->title }}</h4>
                                    <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $rec->description }}</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-bold text-purple-600">+{{ $rec->reward_merit }} Merit</span>
                                        <a href="#" class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700 transition">Tinjau Draf</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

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
                                <div class="group border-b border-gray-100 last:border-0 pb-6 mb-6 last:pb-0 last:mb-0">
                                    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <h4 class="font-black text-gray-900 group-hover:text-indigo-600 transition text-lg">
                                                {{ $project->title }}
                                            </h4>
                                            <div class="flex flex-wrap gap-3 text-xs text-gray-500 mt-2">
                                                <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-black uppercase tracking-widest border border-indigo-100">
                                                    {{ ucfirst($project->status) }}
                                                </span>
                                                <span class="font-bold text-emerald-600 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Rp{{ number_format($project->reward_cash) }}
                                                </span>
                                                <span class="text-purple-600 font-bold">+{{ $project->reward_merit }} Merit</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-2">
                                            <livewire:project-actions :project="$project" :key="'umkm-actions-'.$project->id" />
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
                        <!-- My Invitations (Direct Requests) -->
                        @php
                            $invitations = \App\Models\ProjectApplication::where('talent_id', $user->id)
                                ->where('is_direct_invite', true)
                                ->where('status', 'applied')
                                ->with('project.umkm.umkmProfile')
                                ->latest()
                                ->get();
                        @endphp

                        @if($invitations->isNotEmpty())
                        <div class="bg-indigo-600 rounded-3xl p-6 mb-6 shadow-xl text-white relative overflow-hidden">
                            <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                Undangan Kerjasama Langsung
                            </h3>
                            <p class="text-indigo-100 text-sm mb-6">Beberapa UMKM tertarik untuk bekerjasama spesifik dengan Anda. Cek penawarannya!</p>
                            
                            <div class="space-y-4">
                                @foreach($invitations as $inv)
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="text-xs font-bold text-indigo-200 uppercase">{{ $inv->project->umkm->umkmProfile->brand_name ?? 'UMKM' }}</p>
                                            <h4 class="font-bold text-lg text-white">{{ $inv->project->title }}</h4>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-emerald-300">Rp {{ number_format($inv->project->reward_cash, 0, ',', '.') }}</p>
                                            <p class="text-xs text-indigo-200">+{{ $inv->project->reward_merit }} Merit</p>
                                        </div>
                                    </div>
                                    <p class="text-sm text-indigo-50 line-clamp-2 mb-4">"{{ $inv->message }}"</p>
                                    <div class="flex gap-2">
                                        <button class="flex-1 bg-white text-indigo-600 font-bold py-2 rounded-xl text-sm transition hover:bg-indigo-50">Terima Undangan</button>
                                        <button class="px-4 py-2 bg-indigo-500/50 text-white rounded-xl text-sm hover:bg-indigo-500/70 transition">Detail</button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Projects I'm Working On (Talent) -->
                        @php
                            $workingProjects = \App\Models\Project::where('talent_id', $user->id)
                                ->whereIn('status', ['in progress', 'pending review', 'revision_requested'])
                                ->with('umkm.umkmProfile')
                                ->latest()
                                ->get();
                        @endphp

                        @if($workingProjects->isNotEmpty())
                        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border-2 border-indigo-100 p-8 mb-6">
                            <h3 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Proyek yang Sedang Anda Kerjakan
                            </h3>
                            <div class="space-y-6">
                                @foreach($workingProjects as $p)
                                <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 group hover:border-indigo-300 transition">
                                    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <p class="text-xs font-black text-indigo-600 uppercase tracking-widest mb-1">{{ $p->umkm?->umkmProfile?->brand_name ?? 'UMKM' }}</p>
                                            <h4 class="font-black text-gray-900 text-xl mb-3">{{ $p->title }}</h4>
                                            
                                            <div class="flex flex-wrap gap-3">
                                                <span class="text-xs font-black text-indigo-600 bg-white px-3 py-1 rounded-full shadow-xs border border-indigo-50 uppercase tracking-widest">
                                                    Status: {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                                                </span>
                                                <span class="text-xs font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 uppercase tracking-widest">
                                                    Escrow: Rp{{ number_format($p->escrow_amount) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-2">
                                            <livewire:project-actions :project="$p" :key="'talent-actions-'.$p->id" />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Talent Panel: Job Recommendations (Advanced Filter) -->
                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <h3 class="text-3xl font-black text-gray-900">Peluang Kerja Aktif</h3>
                                <div class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest animate-pulse">
                                    New Projects
                                </div>
                            </div>
                            <livewire:project-filter />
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

                            <livewire:admin.create-recommendation />

                                <div class="border-t border-gray-100 pt-6">
                                    <livewire:admin.project-management />
                                </div>

                                <div class="border-t border-gray-100 pt-6">
                                    <livewire:admin.finance-panel />
                                </div>

                                <div class="border-t border-gray-100 pt-6">
                                    <livewire:admin.exam-review />
                                </div>

                                <div class="border-t border-gray-100 pt-6">
                                    <h4 class="font-bold text-gray-800 mb-4">Aktivitas Sistem & Kerjasama</h4>
                                    <div class="space-y-3">
                                        @php
                                            $events = \App\Models\SystemEvent::latest()->take(5)->get();
                                        @endphp
                                        @forelse($events as $event)
                                        <div class="flex items-center space-x-3 text-sm text-gray-600">
                                            <span class="w-2 h-2 rounded-full @if($event->type == 'exam_submission') bg-purple-500 @elseif($event->type == 'direct_invite') bg-indigo-500 @else bg-emerald-500 @endif"></span>
                                            <span>{{ $event->description }}</span>
                                            <span class="text-xs text-gray-400 ml-auto">{{ $event->created_at->diffForHumans() }}</span>
                                        </div>
                                        @empty
                                        <p class="text-xs text-gray-400 italic">Belum ada aktivitas baru.</p>
                                        @endforelse
                                    </div>
                                </div>
                        </div>
                    @endif

                </div>

                <!-- Right Sidebar (Benefits & Rankings) -->
                <div class="col-span-1 space-y-6">
                    <livewire:daily-checkin />
                    
                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-lg border border-white/60 p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Benefit Marketplace</h3>
                        <p class="text-xs text-gray-500 mb-6">Tukar Merit dengan benefit eksklusif platform.</p>

                        <livewire:benefit-store />
                    </div>

                    @if($user->hasRole('talent'))
                    <div class="bg-linear-to-br from-indigo-900 to-purple-900 rounded-3xl p-6 shadow-xl text-white">
                        <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            Ujian Kompetensi
                        </h3>
                        <p class="text-indigo-200 text-xs mb-6">Selesaikan ujian untuk meningkatkan Reputasi (EXP) dan membuka peluang proyek eksklusif.</p>
                        
                        <div class="space-y-3">
                            @php
                                $availableExams = \App\Models\Exam::all();
                            @endphp
                            @foreach($availableExams as $exam)
                                <a href="{{ route('exams.show', $exam) }}" class="block p-4 bg-white/10 hover:bg-white/20 rounded-2xl border border-white/10 transition group">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4 class="font-bold text-sm group-hover:text-indigo-300">{{ $exam->title }}</h4>
                                            <p class="text-[10px] text-indigo-300 uppercase font-black tracking-widest mt-1">Reward: +{{ $exam->reward_exp }} EXP</p>
                                        </div>
                                        <svg class="w-5 h-5 text-indigo-400 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
