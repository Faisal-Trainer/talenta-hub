<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TalentProfile;
use App\Models\UmkmProfile;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Benefit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        $admin = User::create([
            'name' => 'Admin System',
            'email' => 'admin@bangsal.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        // 2. Create Benefits
        $benefits = [
            ['name' => 'Priority Matching 7 Hari', 'description' => 'Tingkatkan peluang profilmu direkomendasikan.', 'cost_merit' => 500, 'type' => 'boost'],
            ['name' => 'Profil Unggulan (Featured)', 'description' => 'Tampil di halaman depan pencarian UMKM.', 'cost_merit' => 1000, 'type' => 'featured'],
            ['name' => 'Diskon Fee Platform 50%', 'description' => 'Potongan biaya admin saat transaksi cash.', 'cost_merit' => 1500, 'type' => 'discount'],
        ];
        
        foreach ($benefits as $b) {
            Benefit::create($b);
        }

        // 3. Create UMKM Users
        $umkm1 = User::create([
            'name' => 'Budi Jaya',
            'email' => 'umkm1@bangsal.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
            'level' => 3,
            'exp' => 1500,
        ]);
        UmkmProfile::create([
            'user_id' => $umkm1->id,
            'brand_name' => 'Kopi Senja',
            'category' => 'F&B',
            'business_description' => 'Kedai kopi kekinian yang berfokus pada biji kopi lokal nusantara. Membutuhkan konten kreator dan fotografer.',
            'location' => 'Jakarta Selatan',
            'contact' => '08123456789',
            'rating' => 4.8
        ]);
        Wallet::create(['user_id' => $umkm1->id, 'type' => 'merit', 'balance' => 200]);
        Wallet::create(['user_id' => $umkm1->id, 'type' => 'cash', 'balance' => 5000000]);

        $umkm2 = User::create([
            'name' => 'Sinta Kurnia',
            'email' => 'umkm2@bangsal.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
            'level' => 2,
            'exp' => 800,
        ]);
        UmkmProfile::create([
            'user_id' => $umkm2->id,
            'brand_name' => 'Kerajinan Rotan Makmur',
            'category' => 'Handicraft',
            'business_description' => 'UMKM produsen kerajinan rotan. Fokus pada ekspor dan penjualan online.',
            'location' => 'Cirebon',
            'contact' => '08198765432',
            'rating' => 4.5
        ]);
        Wallet::create(['user_id' => $umkm2->id, 'type' => 'merit', 'balance' => 100]);
        Wallet::create(['user_id' => $umkm2->id, 'type' => 'cash', 'balance' => 2500000]);

        // 4. Create Talent Users
        $talent1 = User::create([
            'name' => 'Andi Susanto',
            'email' => 'talent1@bangsal.test',
            'password' => Hash::make('password'),
            'role' => 'talent',
            'level' => 5,
            'exp' => 4500,
        ]);
        TalentProfile::create([
            'user_id' => $talent1->id,
            'headline' => 'Graphic Designer & Illustrator',
            'skill_tags' => ['Photoshop', 'Illustrator', 'Branding'],
            'bio' => 'Desainer grafis dengan pengalaman lebih dari 5 tahun di bidang branding UMKM dan packaging.',
            'location' => 'Bandung',
            'availability' => 'available',
            'completed_project_count' => 12,
            'rating' => 4.9
        ]);
        Wallet::create(['user_id' => $talent1->id, 'type' => 'merit', 'balance' => 3500]);
        Wallet::create(['user_id' => $talent1->id, 'type' => 'cash', 'balance' => 1200000]);

        $talent2 = User::create([
            'name' => 'Rina Melati',
            'email' => 'talent2@bangsal.test',
            'password' => Hash::make('password'),
            'role' => 'talent',
            'level' => 2,
            'exp' => 950,
        ]);
        TalentProfile::create([
            'user_id' => $talent2->id,
            'headline' => 'Social Media Specialist',
            'skill_tags' => ['Instagram', 'TikTok', 'Copywriting'],
            'bio' => 'Social media enthusiast yang selalu update dengan algoritma terbaru. Mampu membuat konten viral untuk UMKM lokal.',
            'location' => 'Jakarta Timur',
            'availability' => 'available',
            'completed_project_count' => 3,
            'rating' => 4.7
        ]);
        Wallet::create(['user_id' => $talent2->id, 'type' => 'merit', 'balance' => 600]);
        Wallet::create(['user_id' => $talent2->id, 'type' => 'cash', 'balance' => 300000]);

        // 5. Create Projects
        $project1 = Project::create([
            'umkm_id' => $umkm1->id,
            'title' => 'Desain Packaging Kolaborasi Baru',
            'description' => 'Kami butuh desainer grafis handal untuk merombak total packaging Kopi Senja edisi akhir tahun.',
            'status' => 'published',
            'reward_cash' => 1500000,
            'reward_merit' => 300,
        ]);

        $project2 = Project::create([
            'umkm_id' => $umkm2->id,
            'title' => 'Pengelolaan Akun TikTok Rotan Makmur',
            'description' => 'Mencari talent yang bisa membuat 15 video per bulan dan mengatur strategi campaign di TikTok.',
            'status' => 'in progress',
            'reward_cash' => 2000000,
            'reward_merit' => 500,
        ]);
        
        $project3 = Project::create([
            'umkm_id' => $umkm1->id,
            'title' => 'Foto Produk Kopi untuk Brosur',
            'description' => 'Dibutuhkan fotografer untuk sesi 1 hari memotret menu kopi 15 varian.',
            'status' => 'published',
            'reward_cash' => 800000,
            'reward_merit' => 100,
        ]);

        // 6. Project Applications
        ProjectApplication::create([
            'project_id' => $project1->id,
            'talent_id' => $talent1->id,
            'status' => 'applied',
            'message' => 'Halo Kopi Senja! Saya sangat tertarik mendesain packaging ini. Saya sertakan link portofolio packaging saya.'
        ]);
        
        ProjectApplication::create([
            'project_id' => $project2->id,
            'talent_id' => $talent2->id,
            'status' => 'accepted',
            'message' => 'Halo! Saya paham algoritma FYP TikTok, siap membantu kerajinan rotan makmur!'
        ]);
    }
}
