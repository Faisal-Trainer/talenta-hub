<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Benefit;
use App\Models\BenefitClaim;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;

class BenefitStore extends Component
{
    public function buyBenefit($benefitId)
    {
        $user = Auth::user();
        $benefit = Benefit::findOrFail($benefitId);

        $meritWallet = $user->wallets()->where('type', 'merit')->first();

        if (!$meritWallet || $meritWallet->balance < $benefit->cost_merit) {
            session()->flash('error', 'Saldo Merit Point Anda tidak mencukupi.');
            return;
        }

        // Process Transaction
        $meritWallet->decrement('balance', $benefit->cost_merit);

        WalletTransaction::create([
            'wallet_id' => $meritWallet->id,
            'amount' => $benefit->cost_merit,
            'type' => 'debit',
            'description' => 'Penukaran Benefit: ' . $benefit->name
        ]);

        BenefitClaim::create([
            'benefit_id' => $benefit->id,
            'user_id' => $user->id,
            'status' => 'active'
        ]);

        $this->dispatch('meritUpdated');
        session()->flash('success', 'Benefit ' . $benefit->name . ' berhasil ditukarkan!');
    }

    public function render()
    {
        $benefits = Benefit::all();
        $myClaims = BenefitClaim::where('user_id', Auth::id())->with('benefit')->get();

        return view('livewire.benefit-store', compact('benefits', 'myClaims'));
    }
}
