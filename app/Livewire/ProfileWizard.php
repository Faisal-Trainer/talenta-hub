<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\WalletTransaction;

class ProfileWizard extends Component
{
    public $step = 1;
    public $isComplete = false;
    public $role;

    // Common fields
    public $location;

    // Talent fields
    public $headline;
    public $bio;

    // UMKM fields
    public $brand_name;
    public $business_description;

    public function mount()
    {
        $user = Auth::user();
        $this->role = $user->role; // assuming 'role' is in users table as seen in migration

        if ($this->role === 'talent') {
            $profile = $user->talentProfile;
            if ($profile) {
                $this->headline = $profile->headline;
                $this->bio = $profile->bio;
                $this->location = $profile->location;
                $this->isComplete = $profile->isComplete();
            }
        } elseif ($this->role === 'umkm') {
            $profile = $user->umkmProfile;
            if ($profile) {
                $this->brand_name = $profile->brand_name;
                $this->business_description = $profile->business_description;
                $this->location = $profile->location;
                $this->isComplete = $profile->isComplete();
            }
        }
    }

    public function saveProfile()
    {
        $user = Auth::user();

        if ($this->role === 'talent') {
            $this->validate([
                'headline' => 'required|min:5',
                'bio' => 'required|min:20',
                'location' => 'required',
            ]);

            $profile = $user->talentProfile;
            $alreadyComplete = $profile->isComplete();

            $profile->update([
                'headline' => $this->headline,
                'bio' => $this->bio,
                'location' => $this->location,
            ]);
        } else {
            $this->validate([
                'brand_name' => 'required|min:3',
                'business_description' => 'required|min:20',
                'location' => 'required',
            ]);

            $profile = $user->umkmProfile;
            $alreadyComplete = $profile->isComplete();

            $profile->update([
                'brand_name' => $this->brand_name,
                'business_description' => $this->business_description,
                'location' => $this->location,
            ]);
        }

        // Reward merit points if this was the first completion
        if (!$alreadyComplete && $profile->isComplete()) {
            $meritWallet = $user->wallets()->where('type', 'merit')->first();
            if ($meritWallet) {
                $meritWallet->increment('balance', 50);
                WalletTransaction::create([
                    'wallet_id' => $meritWallet->id,
                    'amount' => 50,
                    'type' => 'credit',
                    'description' => 'Profile Completion Bonus'
                ]);
                $this->dispatch('meritUpdated');
            }
        }

        $this->isComplete = true;
        session()->flash('success', 'Profil Anda berhasil dilengkapi!');
    }

    public function render()
    {
        return view('livewire.profile-wizard');
    }
}
