<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Benefit;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Basic Exam Infrastructure (Project Based)
        $exam = Exam::create([
            'title' => 'Ujian Kenaikan Level 2: Project Portofolio Dasar',
            'description' => 'Selesaikan proyek sederhana ini untuk membuktikan kemampuan teknis Anda dan naik ke Level 2.',
            'project_instructions' => "TUGAS PROYEK:\n1. Buatlah sebuah karya sesuai keahlian Anda (Landing Page, Desain Logo, atau Video Pendek 15 detik).\n2. Pastikan karya orisinal dan berkualitas.\n3. Upload berkas hasil kerja (PDF/JPG/PNG/MP4) ATAU berikan link (GitHub/Behance/Youtube).\n\nKRITERIA PENILAIAN:\n- Kualitas visual/teknis.\n- Kreativitas.\n- Pemenuhan standar profesional.",
            'min_score' => 100, // Manual approval
            'reward_exp' => 1000,
            'reward_merit' => 200,
            'required_level' => 1,
            'reward_level_up' => true
        ]);

        // 2. Create Initial Benefits for Store
        Benefit::updateOrCreate(['name' => 'High Priority Match'], [
            'description' => 'Mendapatkan prioritas lebih tinggi saat UMKM mencari Talent di kategori Anda.',
            'cost_merit' => 500,
            'type' => 'boost'
        ]);

        Benefit::updateOrCreate(['name' => 'Featured Talent Badge'], [
            'description' => 'Label "Featured" pada profil Anda selama 7 hari untuk menambah kepercayaan UMKM.',
            'cost_merit' => 1000,
            'type' => 'featured'
        ]);

        Benefit::updateOrCreate(['name' => 'Project Booster'], [
            'description' => 'Khusus UMKM: Proyek Anda akan muncul paling atas di halaman pencarian selama 3 hari.',
            'cost_merit' => 750,
            'type' => 'boost'
        ]);
    }
}
