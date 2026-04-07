<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Profil Talent: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-linear-to-br from-purple-50 to-indigo-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left: Profile Details -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/60 p-8">
                        <div class="flex items-center space-x-6 mb-8">
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover border-4 border-purple-200 shadow-md">
                            <div>
                                <h1 class="text-3xl font-black text-gray-900">{{ $user->name }}</h1>
                                <p class="text-indigo-600 font-bold text-lg">{{ $user->talentProfile->headline ?? 'Talent Bangsal' }}</p>
                                <div class="flex items-center mt-2 space-x-4">
                                    <span class="flex items-center text-sm text-gray-500">
                                        <svg class="w-4 h-4 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                        {{ $user->talentProfile->rating ?? 'No rating' }}
                                    </span>
                                    <span class="text-sm text-gray-500 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ $user->talentProfile->location ?? 'Indonesia' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="prose prose-indigo max-w-none">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">Tentang {{ $user->name }}</h3>
                            <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $user->talentProfile->bio ?? 'Belum ada bio.' }}</p>
                        </div>
                        
                        <div class="mt-8 border-t border-gray-100 pt-8">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Keahlian</h3>
                            <div class="flex flex-wrap gap-2">
                                @forelse($user->talentProfile->skill_tags ?? [] as $tag)
                                    <span class="bg-indigo-50 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-bold border border-indigo-100">{{ $tag }}</span>
                                @empty
                                    <p class="text-sm text-gray-400 italic">Belum ada tag keahlian.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Action Sidebar -->
                <div class="space-y-6">
                    @auth
                        @if(Auth::user()->hasRole('umkm'))
                            <livewire:direct-invite :talent="$user" />
                        @endif
                    @endauth
                    
                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 border border-white/60 shadow-lg">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Talent</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Misi Selesai</span>
                                <span class="font-bold text-gray-900">{{ $user->talentProfile->completed_project_count ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Reputasi (EXP)</span>
                                <span class="font-bold text-purple-600">{{ number_format($user->exp) }} XP</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Member Sejak</span>
                                <span class="font-bold text-gray-900">{{ $user->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
