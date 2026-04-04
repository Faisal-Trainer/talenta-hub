<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Moderasi Project UMKM') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-linear-to-br from-indigo-50 to-purple-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-3xl border border-white/50 p-8">
                
                @if (session()->has('message'))
                    <div class="mb-6 bg-emerald-100 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-xl shadow-xs" role="alert">
                        <span class="block sm:inline font-semibold">{{ session('message') }}</span>
                    </div>
                @endif

                <h3 class="text-2xl font-bold mb-6 text-gray-800">Menunggu Persetujuan</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-800 uppercase bg-gray-100/50 rounded-t-xl">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-bold">UMKM</th>
                                <th scope="col" class="px-6 py-4 font-bold">Project Info</th>
                                <th scope="col" class="px-6 py-4 font-bold">Reward</th>
                                <th scope="col" class="px-6 py-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($projects as $project)
                                <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        {{ $project->umkm->umkmProfile->brand_name ?? $project->umkm->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-gray-800">{{ $project->title }}</p>
                                        <p class="text-xs text-gray-500 line-clamp-1 w-64">{{ $project->description }}</p>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">
                                        Rp {{ number_format($project->reward_cash, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button wire:click="approve({{ $project->id }})" 
                                                class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-xl shadow-md text-sm px-5 py-2.5 transition transform hover:scale-105 cursor-pointer">
                                            Approve
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                        Belum ada project yang menunggu persetujuan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
