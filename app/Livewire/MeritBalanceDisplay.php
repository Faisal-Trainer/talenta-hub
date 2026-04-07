<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class MeritBalanceDisplay extends Component
{
    public $balance = 0;

    #[On('meritUpdated')]
    public function updateBalance()
    {
        $this->balance = Auth::user()->merit_balance;
    }

    public function mount()
    {
        $this->updateBalance();
    }

    public function render()
    {
        return view('livewire.merit-balance-display');
    }
}
