<x-mail::message>
# 🎉 Yeay! Project Kamu Sudah Disetujui!

Halo **{{ $project->umkm->umkmProfile->brand_name ?? $project->umkm->name }}**,

Kabar gembira! Project kamu yang berjudul **"{{ $project->title }}"** telah selesai kami tinjau dan kini resmi **dipublikasikan** di platform Bangsal. 

Sekarang, para Talent terbaik kami sudah bisa melihat dan melamar project tersebut.

<x-mail::panel>
**Detail Project:**
- **Judul**: {{ $project->title }}
- **Reward**: Rp {{ number_format($project->reward_cash, 0, ',', '.') }}
- **Status**: Published 🟢
</x-mail::panel>

<x-mail::button :url="route('dashboard')">
Lihat Dashboard
</x-mail::button>

Semoga cepat mendapatkan Talent yang tepat untuk bisnismu!

Salam Hangat,<br>
**Tim Bangsal Platform**
</x-mail::message>
