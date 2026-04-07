# Rencana Rebranding: Bangsal ke LexiMove

Berdasarkan keputusan akhir, platform ini akan menggunakan nama resmi **LexiMove** (LexiMove.com). Tugas ini mencakup pembaruan teks, konfigurasi, dan identitas sistem.

## User Review Required

> [!IMPORTANT]
> **Format Nama:** Saya akan menggunakan "LexiMove" sebagai nama aplikasi utama di UI. Apakah Anda ingin label "LexiMove.com" (dengan dotcom) muncul di Logo/Header, atau cukup "LexiMove" saja?
> 
> **Email Sistem:** Saya akan memperbarui domain email simulasi di seeder (misal: `admin@bangsal.test` menjadi `admin@leximove.com`). Apakah ini sudah sesuai?

## Perubahan yang Diusulkan

---

### 1. Konfigurasi Lingkungan (.env)
- Memperbarui `APP_NAME` menjadi `LexiMove`.
- Memperbarui `MAIL_FROM_NAME` dan `MAIL_FROM_ADDRESS` (sebagai placeholder).

---

### 2. Antarmuka Pengguna (Blade Templates)
Melakukan penggantian teks "Bangsal" di seluruh halaman:
- **Welcome Page**: Judul, Meta Tags, Hero Section.
- **Dashboard**: Judul halaman dan deskripsi widget.
- **Components**: Navigation, Footer, Modals.
- **About Page**: Visi & Misi LexiMove.

---

### 3. Data & Metadata
- **Seeder**: Mengganti domain email dummy dari `@bangsal.test` menjadi `@leximove.com`.
- **SEO Metadata**: Memperbarui @section('title') dan meta description untuk optimalisasi brand baru.

---

### 4. Dokumentasi Internal
- Memperbarui file `implementation_plan.md` dan `walkthrough.md` agar konsisten dengan brand baru.

---

## Rencana Verifikasi

### Manual Verification
- Cek tab browser: Pastikan judul tertulis "LexiMove".
- Cek Footer & Header: Pastikan tidak ada "Bangsal" yang tertinggal.
- Pengecekan Grep: Menjalankan pencarian ulang untuk memastikan kata "Bangsal" sudah nol di seluruh folder proyek.
