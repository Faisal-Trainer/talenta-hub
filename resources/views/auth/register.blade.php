<x-guest-layout>
    <div class="min-h-screen bg-slate-900 flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden" x-data="{ role: 'talent' }">
        <!-- Background elements (Orbs) -->
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-purple-600/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse"></div>
        <div class="absolute bottom-1/4 left-1/4 w-[500px] h-[500px] bg-amber-500/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse" style="animation-delay: 2s;"></div>

        <div class="w-full max-w-2xl z-10">
            <div class="text-center mb-8">
                <a href="/">
                    <x-authentication-card-logo />
                </a>
                <h2 class="mt-6 text-3xl font-extrabold text-white">
                    Bergabung dengan Bangsal
                </h2>
                <p class="mt-2 text-sm text-gray-300">
                    Mulai perjalanan Anda sebagai Talent atau UMKM
                </p>
            </div>

            <x-validation-errors class="mb-4" />

            <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl p-8">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <!-- Role Selection -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-200 mb-4">Pilih Peran Anda</label>
                        <!-- hidden input for role -->
                        <input type="hidden" name="role" x-model="role">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Talent Card -->
                            <div @click="role = 'talent'"
                                 :class="{'border-purple-500 bg-purple-500/20 shadow-purple-500/20': role === 'talent', 'border-white/10 hover:border-white/30 hover:bg-white/5': role !== 'talent'}"
                                 class="cursor-pointer border-2 rounded-2xl p-4 transition-all duration-300 text-center flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full bg-linear-to-tr from-purple-500 to-indigo-500 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">Talent Freelancer</h3>
                                <p class="text-xs text-gray-400">Kerjakan Misi, dapatkan Cash & Merit.</p>
                            </div>

                            <!-- UMKM Card -->
                            <div @click="role = 'umkm'"
                                 :class="{'border-amber-500 bg-amber-500/20 shadow-amber-500/20': role === 'umkm', 'border-white/10 hover:border-white/30 hover:bg-white/5': role !== 'umkm'}"
                                 class="cursor-pointer border-2 rounded-2xl p-4 transition-all duration-300 text-center flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full bg-linear-to-tr from-amber-500 to-orange-500 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">Pelaku UMKM</h3>
                                <p class="text-xs text-gray-400">Posting Misi, temukan talenta terbaik.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Input Fields -->
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Common Fields -->
                        <div>
                            <x-label for="name" value="{{ __('Nama Lengkap') }}" class="text-gray-300" />
                            <x-input id="name" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Budi Santoso" />
                        </div>

                        <div>
                            <x-label for="email" value="{{ __('Email') }}" class="text-gray-300" />
                            <x-input id="email" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="budi@example.com" />
                        </div>
                        
                        <div>
                            <x-label for="whatsapp_number" value="{{ __('Nomor WhatsApp') }}" class="text-gray-300" />
                            <x-input id="whatsapp_number" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="text" name="whatsapp_number" :value="old('whatsapp_number')" required placeholder="08123456789" />
                        </div>

                        <!-- Conditional Fields -->
                        
                        <!-- For Talent -->
                        <div x-show="role === 'talent'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                            <x-label for="headline" value="{{ __('Headline / Keahlian Utama') }}" class="text-gray-300" />
                            <x-input id="headline" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="text" name="headline" :value="old('headline')" placeholder="Contoh: Social Media Specialist" />
                        </div>

                        <!-- For UMKM -->
                        <div x-show="role === 'umkm'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                            <x-label for="brand_name" value="{{ __('Nama Bisnis / Toko') }}" class="text-gray-300" />
                            <x-input id="brand_name" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-amber-500 focus:ring-amber-500/50" type="text" name="brand_name" :value="old('brand_name')" placeholder="Contoh: Kopi Kenangan Senja" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="password" value="{{ __('Password') }}" class="text-gray-300" />
                                <x-input id="password" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="password" name="password" required autocomplete="new-password" />
                            </div>

                            <div>
                                <x-label for="password_confirmation" value="{{ __('Konfirmasi Password') }}" class="text-gray-300" />
                                <x-input id="password_confirmation" class="block mt-1 w-full bg-white/5 border-white/20 text-white placeholder-gray-500 focus:border-purple-500 focus:ring-purple-500/50" type="password" name="password_confirmation" required autocomplete="new-password" />
                            </div>
                        </div>
                    </div>

                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="mt-6">
                            <x-label for="terms">
                                <div class="flex items-center text-gray-300">
                                    <x-checkbox name="terms" id="terms" required class="bg-white/5 border-white/20" />

                                    <div class="ms-2 text-sm">
                                        {!! __('Saya setuju dengan :terms_of_service dan :privacy_policy', [
                                                'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-purple-400 hover:text-purple-300">'.__('Syarat Ketentuan').'</a>',
                                                'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-purple-400 hover:text-purple-300">'.__('Kebijakan Privasi').'</a>',
                                        ]) !!}
                                    </div>
                                </div>
                            </x-label>
                        </div>
                    @endif

                    <div class="flex items-center justify-between mt-8">
                        <a class="underline text-sm text-gray-400 hover:text-white" href="{{ route('login') }}">
                            {{ __('Sudah punya akun?') }}
                        </a>

                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-(--color-primary-600) hover:bg-(--color-primary-500) text-white font-semibold rounded-xl shadow-lg shadow-purple-500/30 transition-all duration-300 transform hover:scale-105" style="background-color: var(--color-primary-600);">
                            {{ __('Daftar Sekarang') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
