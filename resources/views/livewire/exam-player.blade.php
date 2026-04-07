<div class="max-w-4xl mx-auto space-y-8">
    <!-- Instruksi Tugas -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-indigo-600 p-8 text-white">
            <h2 class="text-3xl font-black mb-2 flex items-center gap-3">
                <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Instruksi Proyek: {{ $exam->title }}
            </h2>
            <p class="text-indigo-100 opacity-90">Selesaikan tugas di bawah ini untuk membuktikan keahlian Anda dan naik level.</p>
        </div>
        <div class="p-8 prose max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($exam->project_instructions ?? 'Administrator belum memberikan instruksi detail untuk proyek ini.')) !!}
        </div>
    </div>

    @if(!$isSubmitted)
        <!-- Form Submisi -->
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Kirim Hasil Pekerjaan</h3>
            
            <form wire:submit.prevent="submitProject" class="space-y-6">
                <!-- Submission Link -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Link Proyek / Demo (Opsional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        </span>
                        <input type="url" wire:model="submission_link" class="w-full pl-12 pr-4 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-indigo-600 focus:bg-white transition shadow-inner" placeholder="https://youtube.com/watch?v=... atau https://behance.net/...">
                    </div>
                    @error('submission_link') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Submission File -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Dokumen Pendukung (PDF / ZIP / Bukti)</label>
                    <div class="relative group">
                        <input type="file" wire:model="submission_file" class="hidden" id="file_upload">
                        <label for="file_upload" class="flex flex-col items-center justify-center w-full p-8 border-2 border-dashed border-gray-200 rounded-3xl cursor-pointer hover:bg-gray-50 transition group-hover:border-indigo-300">
                            <svg class="w-10 h-10 text-gray-300 group-hover:text-indigo-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <span class="text-sm font-bold text-gray-500 group-hover:text-indigo-600">
                                @if($submission_file) {{ $submission_file->getClientOriginalName() }} @else Pilih file atau geser ke ke sini @endif
                            </span>
                            <span class="text-xs text-gray-400 mt-1 uppercase font-black tracking-widest">Max 5MB (PDF/ZIP)</span>
                        </label>
                    </div>
                    <div wire:loading wire:target="submission_file" class="mt-2 text-xs text-indigo-600 font-bold animate-pulse">Sedang mengunggah file...</div>
                    @error('submission_file') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-gray-900 hover:bg-black text-white font-black py-5 rounded-2xl transition shadow-xl transform hover:scale-[1.02] active:scale-95 disabled:opacity-50">
                        <span wire:loading.remove wire:target="submitProject">Kirim Hasil Proyek</span>
                        <span wire:loading wire:target="submitProject">Mengirim Submisi...</span>
                    </button>
                </div>
            </form>
        </div>
    @else
        <!-- Keadaan Sudah Terkirim -->
        <div class="bg-white rounded-3xl shadow-xl p-12 text-center border border-gray-100">
            <div class="w-24 h-24 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-8 animate-pulse">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="text-3xl font-black text-gray-900 mb-2">Proyek Menunggu Kurasi</h2>
            <p class="text-gray-500 text-lg mb-10 max-w-md mx-auto">Kami telah menerima hasil pekerjaan Anda. Admin akan meninjau kualitas proyek sebelum memberikan Anda kenaikan level.</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-10 py-4 rounded-xl font-bold uppercase tracking-widest text-sm shadow-lg hover:bg-black transition">Dashboard</a>
                <button disabled class="bg-indigo-50 text-indigo-400 px-10 py-4 rounded-xl font-bold uppercase tracking-widest text-sm border border-indigo-100">Review Sedang Berjalan</button>
            </div>
        </div>
    @endif
</div>
