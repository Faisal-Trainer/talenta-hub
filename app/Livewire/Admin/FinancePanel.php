<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SystemEvent;
use App\Models\User;
use App\Services\FinanceService;

class FinancePanel extends Component
{
    public function approveTopUp($eventId)
    {
        $event = SystemEvent::findOrFail($eventId);
        $userId = $event->metadata['user_id'];
        $amount = $event->metadata['amount'];

        $user = User::findOrFail($userId);
        
        $finance = app(FinanceService::class);
        $finance->processTopUp($user, $amount);

        // Update event description to show it's done
        $event->update([
            'description' => "[SELESAI] " . $event->description,
            'type' => 'topup_completed'
        ]);

        session()->flash('success', "Top-up saldo " . $user->name . " berhasil disetujui!");
    }

    public function rejectTopUp($eventId)
    {
        $event = SystemEvent::findOrFail($eventId);
        $event->delete();
        
        session()->flash('error', "Permintaan top-up telah ditolak.");
    }

    public function render()
    {
        $pendingTopups = SystemEvent::where('type', 'topup_requested')
            ->latest()
            ->get();

        return view('livewire.admin.finance-panel', compact('pendingTopups'));
    }
}
