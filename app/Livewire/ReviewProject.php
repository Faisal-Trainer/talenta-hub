<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Models\Review;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;

class ReviewProject extends Component
{
    public $project;
    public $rating = 5;
    public $comment;
    public $isReviewerTalent = false;

    public function mount(Project $project)
    {
        $this->project = $project;
        
        // Determine if current user is Talent or UMKM for this project
        if (Auth::id() === $project->talent_id) {
            $this->isReviewerTalent = true;
        }
    }

    public function submitReview()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|min:5',
        ]);

        $reviewerId = Auth::id();
        $revieweeId = $this->isReviewerTalent ? $this->project->umkm_id : $this->project->talent_id;

        // Save Review
        Review::create([
            'project_id' => $this->project->id,
            'reviewer_id' => $reviewerId,
            'reviewee_id' => $revieweeId,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ]);

        // Reward Merit only for Talent if receiving positive review (4-5 stars)
        if (!$this->isReviewerTalent && $this->rating >= 4) {
            $talent = \App\Models\User::find($this->project->talent_id);
            $meritWallet = $talent->wallets()->where('type', 'merit')->first();
            
            if ($meritWallet) {
                $bonus = 50; // Bonus Merit for good work
                $meritWallet->increment('balance', $bonus);
                
                WalletTransaction::create([
                    'wallet_id' => $meritWallet->id,
                    'amount' => $bonus,
                    'type' => 'credit',
                    'description' => 'Bonus Merit: Review Positif dari UMKM'
                ]);
            }
        }

        // Update Reviewee Profile Rating
        $this->updateProfileRating($revieweeId);

        session()->flash('success', 'Terima kasih, ulasan Anda telah disimpan!');
        $this->dispatch('reviewSubmitted');
    }

    protected function updateProfileRating($userId)
    {
        $user = \App\Models\User::find($userId);
        $avgRating = Review::where('reviewee_id', $userId)->avg('rating');

        if ($user->hasRole('talent')) {
            $user->talentProfile()->update(['rating' => round($avgRating, 1)]);
        } else {
            $user->umkmProfile()->update(['rating' => round($avgRating, 1)]);
        }
    }

    public function render()
    {
        return view('livewire.review-project');
    }
}
