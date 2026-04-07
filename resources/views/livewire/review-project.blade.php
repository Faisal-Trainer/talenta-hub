<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/60 p-8">
    @if(session()->has('success'))
        <div class="p-6 bg-emerald-50 text-emerald-700 rounded-2xl border border-emerald-100 flex flex-col items-center text-center">
            <svg class="w-16 h-16 mb-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h3 class="text-xl font-bold mb-2">Ulasan Berhasil Dikirim!</h3>
            <p>{{ session('success') }}</p>
        </div>
    @else
        <div class="mb-8">
            <h3 class="text-2xl font-black text-gray-900 mb-2">Bagaimana Pengalaman Anda?</h3>
            <p class="text-gray-500">Berikan ulasan Anda untuk kolaborasi pada proyek <strong>{{ $project->title }}</strong>.</p>
        </div>

        <form wire:submit.prevent="submitReview" class="space-y-6">
            <!-- Rating Stars -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">Rating Penilaian</label>
                <div class="flex items-center space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" wire:click="$set('rating', {{ $i }})" class="focus:outline-none transition transform hover:scale-110">
                            <svg class="w-10 h-10 {{ $rating >= $i ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </button>
                    @endfor
                </div>
                @error('rating') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Comment -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">Berikan Feedback Detail</label>
                <textarea wire:model="comment" rows="5" class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500/50" placeholder="Apa yang Anda sukai? Apa yang perlu ditingkatkan?"></textarea>
                @error('comment') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            @if(!$isReviewerTalent && $rating >= 4)
                <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-2xl flex items-center space-x-3">
                    <div class="bg-white p-2 rounded-lg shadow-sm">🚀</div>
                    <p class="text-sm text-indigo-700"><strong>Keren!</strong> Karena Anda memberi rating tinggi, Talent akan mendapatkan bonus Merit Point sebagai apresiasi kerja kerasnya.</p>
                </div>
            @endif

            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl transition shadow-xl transform hover:scale-105 uppercase tracking-widest">
                Kirim Ulasan & Berikan Reward
            </button>
        </form>
    @endif
</div>
