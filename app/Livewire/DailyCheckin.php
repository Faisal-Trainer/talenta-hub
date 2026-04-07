<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Attributes\On;

class DailyCheckin extends Component
{
    public $checkedInToday = false;
    public $meritAmount = 10;

    public function mount()
    {
        $this->checkIfCheckedIn();
    }

    public function checkIfCheckedIn()
    {
        $user = Auth::user();
        $meritWallet = $user->wallets()->where('type', 'merit')->first();

        if (!$meritWallet) {
            $this->checkedInToday = false;
            return;
        }

        $todayCheckin = WalletTransaction::where('wallet_id', $meritWallet->id)
            ->where('description', 'Daily Check-in')
            ->whereDate('created_at', Carbon::today())
            ->exists();

        $this->checkedInToday = $todayCheckin;
    }

    public function checkIn()
    {
        $user = Auth::user();
        $meritWallet = $user->wallets()->where('type', 'merit')->first();

        if (!$meritWallet) {
            $meritWallet = Wallet::create([
                'user_id' => $user->id,
                'type' => 'merit',
                'balance' => 0
            ]);
        }

        if ($this->checkedInToday) {
            session()->flash('error', 'Anda sudah absen hari ini.');
            return;
        }

        // Add Merit Points
        $meritWallet->increment('balance', $this->meritAmount);

        // Record Transaction
        WalletTransaction::create([
            'wallet_id' => $meritWallet->id,
            'amount' => $this->meritAmount,
            'type' => 'credit',
            'description' => 'Daily Check-in'
        ]);

        $this->checkedInToday = true;
        session()->flash('success', 'Selamat! Anda mendapatkan ' . $this->meritAmount . ' Merit Point.');
        
        // Refresh the page or dispatch event to update other components
        $this->dispatch('meritUpdated');
    }

    public function render()
    {
        return view('livewire.daily-checkin');
    }
}
