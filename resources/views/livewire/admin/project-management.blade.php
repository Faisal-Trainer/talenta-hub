<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-purple-100">
    <div class="bg-gray-50 border-b border-gray-100 px-8 py-6 flex justify-between items-center">
        <h3 class="text-xl font-black text-gray-900 border-l-4 border-purple-600 pl-4">Pengawasan & Over-assignment Proyek</h3>
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Logic B: Admin Intervention</span>
    </div>

    <div class="p-8">
        @if(session()->has('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl mb-6 font-bold text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($activeProjects->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-400 uppercase font-black text-[10px] tracking-widest border-b border-gray-50">
                            <th class="pb-4 px-2">Proyek / UMKM</th>
                            <th class="pb-4 px-2">Talent Aktif</th>
                            <th class="pb-4 px-2">Dana Escrow</th>
                            <th class="pb-4 px-2 text-center">Ganti Talent (Tunjuk Langsung)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($activeProjects as $project)
                            <tr class="group hover:bg-gray-50/50 transition">
                                <td class="py-4 px-2">
                                    <p class="font-black text-gray-900">{{ $project->title }}</p>
                                    <p class="text-[10px] font-bold text-purple-600 uppercase">{{ $project->umkm?->umkmProfile?->brand_name ?? 'UMKM' }}</p>
                                </td>
                                <td class="py-4 px-2">
                                    @if($project->talent)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center text-[10px] font-bold text-indigo-600">{{ substr($project->talent->name, 0, 1) }}</div>
                                            <span class="font-bold text-gray-700">{{ $project->talent->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">Belum ada Talent</span>
                                    @endif
                                </td>
                                <td class="py-4 px-2 font-black text-emerald-600">
                                    Rp{{ number_format($project->escrow_amount) }}
                                </td>
                                <td class="py-4 px-2">
                                    <div class="flex gap-2 items-center justify-end">
                                        <select wire:model="selectedTalent.{{ $project->id }}" class="bg-white border-gray-100 rounded-xl text-[10px] font-bold focus:ring-purple-600 px-3 py-2 w-40">
                                            <option value="">Pilih Talent Pengganti...</option>
                                            @foreach($talents as $t)
                                                @if($project->talent_id != $t->id)
                                                    <option value="{{ $t->id }}">{{ $t->name }} (Lv.{{ $t->level }})</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button wire:click="reassign({{ $project->id }})" class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition shadow-lg active:scale-95">Assign</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-12 text-center">
                <p class="text-gray-400 font-bold italic">Tidak ada proyek aktif yang perlu diawasi.</p>
            </div>
        @endif
    </div>
</div>
