# Rencana Pengembangan Bangsal (Talent-UMKM Ecosystem)

Dokumen ini merinci peta jalan pengembangan aplikasi **Bangsal**, sebuah platform kolaborasi antara Talent (Freelancer) dan UMKM yang berfokus pada reputasi dan pertumbuhan bersama.

## User Review Required

> [!IMPORTANT]
> **Prioritas:** Sesuai instruksi, kita akan mengerjakan **Fase 1 (Fondasi)** sekaligus mengintegrasikan **Sistem Merit Point** sebagai prioritas utama.
> 
> **Fitur Baru (Fase 2):** 
> - **Opsi B Proyek:** Admin dapat memberikan rekomendasi draf proyek.
> - **Direct Request:** UMKM dapat mengundang Talent secara langsung (diketahui Admin).

## Peta Jalan Pengembangan (Roadmap)

---

### Fase 1: Fondasi & Sistem Merit Point (PRIORITAS)
Penguatan sistem autentikasi, manajemen profil, dan utilitas poin.
- [ ] **Registrasi Role-Specific**: Memisahkan alur pendaftaran antara Talent dan UMKM.
- [ ] **Wizard Profil & Izin**: Form langkah-demi-langkah dan pengaturan permission (Spatie).
- [ ] **Sistem Merit Point Dasar**: 
    - Logika penambahan/pengurangan Merit Point.
    - Integrasi saldo Merit di Dashboard.
    - Fitur "Daily Check-in" atau aksi awal untuk mendapatkan Merit.

### Fase 2: Core Marketplace (Proyek & Lamaran - Update)
Fungsionalitas utama dengan tambahan fleksibilitas kolaborasi.
- [ ] **Siklus Hidup Proyek (Dua Opsi)**: 
    - **Opsi A**: UMKM membuat draf -> Admin Approve.
    - **Opsi B**: Admin memberikan rekomendasi draf proyek kepada UMKM.
- [ ] **Manajemen Lamaran & Undangan**: 
    - Talent melamar ke proyek (Alur Standar).
    - **Direct to Talent**: UMKM mengundang Talent secara langsung. Admin mendapatkan notifikasi untuk setiap undangan langsung ini.
- [ ] **Dashboard Dinamis**: Navigasi dan ringkasan data yang berbeda berdasarkan peran pengguna.

### Fase 3: Sistem Reputasi & Gamifikasi (EXP & Merit)
Fitur unik Bangsal untuk membangun kepercayaan.
- [ ] **Logika EXP**: Penambahan poin pengalaman otomatis setelah proyek selesai atau mendapatkan review positif.
- [ ] **Merit Point Store**: Logika penggunaan Merit Point untuk fitur prioritas (misal: "Boost Project" untuk UMKM atau "Featured Profile" untuk Talent).
- [ ] **Sistem Review Mutual**: Penilaian dua arah setelah kolaborasi selesai untuk membangun kredibilitas kedua pihak.

### Fase 4: Keuangan & Wallet
Transparansi dan keamanan pembayaran.
- [ ] **Wallet Dashboard**: Visualisasi saldo Cash dan Merit Point secara terpisah.
- [ ] **Histori Transaksi**: Pencatatan setiap pergerakan saldo (pembayaran proyek, penarikan dana, penggunaan merit).
- [ ] **Sistem Escrow Sederhana**: Menahan dana proyek hingga milestone disetujui untuk keamanan Talent.

### Fase 5: Komunikasi & Notifikasi
Meningkatkan interaksi antar pengguna.
- [ ] **Sistem Pesan Internal**: Chat real-time menggunakan Livewire/Reverb untuk diskusi proyek.
- [ ] **Notifikasi Multi-channel**: Notifikasi email dan in-app untuk status lamaran, pembayaran, dan pesan baru.

### Fase 6: Inovasi AI (Opsi Lanjutan)
Menggunakan Gemini AI untuk nilai tambah platform.
- [ ] **AI-Powered Matchmaking**: Mencocokkan proyek UMKM dengan Talent yang paling relevan berdasarkan skill.
- [ ] **SEO & Content Lab**: Alat bantu bagi UMKM untuk menulis deskripsi proyek yang menarik dan SEO-friendly.

---

## Rincian Teknis & Perubahan File

### [Component Name] Fondasi & Core

#### [MODIFY] [web.php](file:///c:/xampp/htdocs/talent-umkm-app/routes/web.php)
- Penambahan rute untuk profil, manajemen proyek, dan transaksi.
- Pengelompokan rute berdasarkan role (Talent vs UMKM).

#### [MODIFY] [User.php](file:///c:/xampp/htdocs/talent-umkm-app/app/Models/User.php)
- Optimalisasi relasi ke `TalentProfile` dan `UmkmProfile`.
- Tambahan method pembantu untuk pengecekan role dan saldo.

#### [NEW] [ProjectController.php](file:///c:/xampp/htdocs/talent-umkm-app/app/Http/Controllers/ProjectController.php)
- Implementasi lengkap CRUD proyek.

#### [NEW] [ProjectApplicationComponent.php](file:///c:/xampp/htdocs/talent-umkm-app/app/Livewire/ProjectApplicationComponent.php)
- Komponen Livewire untuk draf lamaran secara real-time.

---

## Rencana Verifikasi

### Automated Tests
- `php artisan test`: Menjalankan unit test untuk memastikan logika wallet dan transaksi akurat.
- Browser Testing: Menguji alur pendaftaran hingga publikasi proyek menggunakan tools browser.

### Manual Verification
- Simulasi peran Talent: Mendaftar, melamar proyek, dan mendapatkan review.
- Simulasi peran UMKM: Membuka proyek, menyeleksi talent, dan melakukan pembayaran.
