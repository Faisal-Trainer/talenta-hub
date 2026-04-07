<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\UserExam;
use App\Models\SystemEvent;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;

class ExamReview extends Component
{
    public $feedback = [];
    public $activeTab = 'pending';

    public function approve($userExamId)
    {
        $userExam = UserExam::with(['user', 'exam'])->findOrFail($userExamId);
        
        $userExam->update([
            'status' => 'passed',
            'score' => 100, // Manual approval = perfect score
            'admin_feedback' => $this->feedback[$userExamId] ?? 'Lulus kurasi Admin! Proyek Anda sangat baik.'
        ]);

        $user = $userExam->user;
        
        // REWARD: Level Up + EXP + Merit
        $user->increment('level');
        $user->increment('exp', $userExam->exam->reward_exp);
        
        $meritWallet = $user->wallets()->where('type', 'merit')->first();
        if ($meritWallet && $userExam->exam->reward_merit > 0) {
            $meritWallet->increment('balance', $userExam->exam->reward_merit);
            
            WalletTransaction::create([
                'wallet_id' => $meritWallet->id,
                'amount' => $userExam->exam->reward_merit,
                'type' => 'credit',
                'description' => 'Reward Lulus Ujian: ' . $userExam->exam->title
            ]);
        }

        // Notification for Talent
        SystemEvent::create([
            'type' => 'exam_passed',
            'description' => 'Selamat ' . $user->name . '! Anda lulus ujian ' . $userExam->exam->title . ' dan naik ke Level ' . $user->level,
            'metadata' => ['user_id' => $user->id]
        ]);

        session()->flash('success', 'Talent ' . $user->name . ' telah berhasil diluluskan!');
    }

    public function reject($userExamId)
    {
        $userExam = UserExam::with(['user', 'exam'])->findOrFail($userExamId);
        
        $userExam->update([
            'status' => 'failed',
            'admin_feedback' => $this->feedback[$userExamId] ?? 'Hasil proyek belum memenuhi standar. Silakan perbaiki dan coba lagi.'
        ]);

        // Delete previous submission so they can try again or just keep it as failed
        // For project-based, maybe keep it and let them update.
        
        SystemEvent::create([
            'type' => 'exam_failed',
            'description' => 'Maaf ' . $userExam->user->name . ', submisi proyek Anda belum lulus kurasi Admin.',
            'metadata' => ['user_id' => $userExam->user->id]
        ]);

        session()->flash('error', 'Submisi telah ditolak dengan feedback.');
    }

    public function render()
    {
        $submissions = UserExam::with(['user', 'exam'])
            ->where('status', 'failed')
            ->whereNotNull('submission_link')
            ->latest()
            ->get();

        return view('livewire.admin.exam-review', compact('submissions'));
    }
}
