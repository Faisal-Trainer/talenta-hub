<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SystemEvent;
use Illuminate\Support\Facades\Auth;

class TopUpWallet extends Component
{
    public $amount;
    public $showModal = false;

    protected $rules = [
        'amount' => 'required|numeric|min:10000|max:10000000',
    ];

    public function requestTopUp()
    {
        $this->validate();

        SystemEvent::create([
            'type' => 'topup_requested',
            'description' => "UMKM " . Auth::user()->name . " meminta top-up saldo tunai sebesar Rp " . number_format($this->amount),
            'metadata' => [
                'user_id' => Auth::id(),
                'amount' => $this->amount
            ]
        ]);

        $this->reset('amount');
        $this->showModal = false;
        
        session()->flash('success', 'Permintaan top-up telah dikirim ke Admin untuk verifikasi.');
    }

    public function render()
    {
        return view('livewire.top-up-wallet');
    }
}
