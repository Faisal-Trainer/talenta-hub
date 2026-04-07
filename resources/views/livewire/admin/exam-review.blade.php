<div class="space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-black text-gray-900 border-l-8 border-indigo-600 pl-4">Kurasi Ujian Proyek</h2>
        <span class="bg-indigo-100 text-indigo-700 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-widest">{{ $submissions->count() }} Submisi Menunggu</span>
    </div>

    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-2xl border border-emerald-100 font-bold animate-bounce text-center mb-6">
            {{ session('success') }}
        </div>
    @endif

    @foreach($submissions as $sub)
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100 hover:border-indigo-200 transition group">
            <div class="flex flex-col lg:flex-row justify-between gap-8">
                <!-- Data Talent & Proyek -->
                <div class="flex-1">
                    <div class="flex items-center space-x-4 mb-4">
                        <img src="{{ $sub->user->profile_photo_url }}" alt="" class="w-12 h-12 rounded-full border-2 border-indigo-100">
                        <div>
                            <h3 class="font-black text-gray-900 text-lg">{{ $sub->user->name }}</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Sekarang: Level {{ $sub->user->level }} ({{ number_format($sub->user->exp) }} EXP)</p>
                        </div>
                    </div>
                    
                    <h4 class="text-indigo-600 font-bold text-sm uppercase tracking-wider mb-2">Target Ujian: {{ $sub->exam->title }}</h4>
                    <p class="text-gray-500 text-xs mb-6 font-bold">Lulus = Naik ke Level {{ $sub->user->level + 1 }} & +{{ number_format($sub->exam->reward_exp) }} EXP</p>
                    
                    <!-- Submission Metadata -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ $sub->submission_link }}" target="_blank" class="flex items-center bg-gray-50 p-4 rounded-2xl border border-gray-100 hover:bg-gray-100 transition group/link">
                            <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg group-hover/link:bg-indigo-600 group-hover/link:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </span>
                            <div class="ml-3">
                                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Link Proyek</p>
                                <p class="text-sm font-bold text-gray-800 truncate max-w-[150px]">{{ parse_url($sub->submission_link, PHP_URL_HOST) }}</p>
                            </div>
                        </a>

                        @if($sub->submission_file)
                        <a href="{{ Storage::url($sub->submission_file) }}" target="_blank" class="flex items-center bg-gray-50 p-4 rounded-2xl border border-gray-100 hover:bg-gray-100 transition group/file">
                            <span class="p-2 bg-purple-50 text-purple-600 rounded-lg group-hover/file:bg-purple-600 group-hover/file:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </span>
                            <div class="ml-3">
                                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Unduh Berkas</p>
                                <p class="text-sm font-bold text-gray-800">PDF/Dokumentasi</p>
                            </div>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Kurasi Panel -->
                <div class="lg:w-1/3 bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-3">Feedback Admin (Wajib)</label>
                    <textarea wire:model="feedback.{{ $sub->id }}" class="w-full bg-white border-gray-200 rounded-xl text-sm focus:ring-indigo-600 focus:border-indigo-600 p-4" rows="3" placeholder="Contoh: Sangat bagus, perhatikan clean code."></textarea>
                    
                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <button wire:click="reject({{ $sub->id }})" class="bg-white border-2 border-rose-100 text-rose-500 font-bold py-3 rounded-xl hover:bg-rose-500 hover:text-white transition text-sm">Gagal</button>
                        <button wire:click="approve({{ $sub->id }})" class="bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition shadow-lg text-sm">Lulus!</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @if($submissions->isEmpty())
        <div class="py-20 text-center bg-white/50 rounded-3xl border-2 border-dashed border-gray-200 backdrop-blur-md">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
            <p class="text-gray-400 font-bold">Belum ada submisi yang perlu dikurasi.</p>
        </div>
    @endif
</div>
