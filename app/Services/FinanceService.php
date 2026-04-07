<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\SystemEvent;
use Illuminate\Support\Facades\DB;
use Exception;

class FinanceService
{
    /**
     * Lock project funds from UMKM wallet into escrow.
     */
    public function lockFunds(Project $project)
    {
        $umkm = $project->umkm;
        $amount = $project->reward_cash;
        
        if ($amount <= 0) return true;

        return DB::transaction(function () use ($umkm, $project, $amount) {
            $wallet = $umkm->wallets()->where('type', 'cash')->lockForUpdate()->first();

            if (!$wallet || $wallet->balance < $amount) {
                throw new Exception("Saldo tunai UMKM tidak mencukupi untuk memulai proyek ini.");
            }

            // Debit UMKM
            $wallet->decrement('balance', $amount);
            
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'debit',
                'description' => "Escrow Locked: Proyek '{$project->title}'"
            ]);

            // Update Project Escrow
            $project->update(['escrow_amount' => $amount]);

            return true;
        });
    }

    /**
     * Release escrow funds to the ACTIVE talent of the project.
     */
    public function releaseFunds(Project $project)
    {
        if ($project->escrow_amount <= 0 || !$project->talent_id) return true;

        return DB::transaction(function () use ($project) {
            $talent = $project->talent;
            $amount = $project->escrow_amount;

            $wallet = $talent->wallets()->firstOrCreate(
                ['user_id' => $talent->id, 'type' => 'cash'],
                ['balance' => 0]
            );

            // Credit Talent
            $wallet->increment('balance', $amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'credit',
                'description' => "Payout: Proyek '{$project->title}' Selesai"
            ]);

            // Clear Escrow
            $project->update(['escrow_amount' => 0]);

            return true;
        });
    }

    /**
     * Refund escrow funds back to UMKM (if project is cancelled).
     */
    public function voidEscrow(Project $project)
    {
        if ($project->escrow_amount <= 0) return true;

        return DB::transaction(function () use ($project) {
            $umkm = $project->umkm;
            $amount = $project->escrow_amount;

            $wallet = $umkm->wallets()->where('type', 'cash')->first();
            
            if ($wallet) {
                $wallet->increment('balance', $amount);
                
                WalletTransaction::create([
                    'wallet_id' => $wallet->id,
                    'amount' => $amount,
                    'type' => 'credit',
                    'description' => "Refund Escrow: Pembatalan Proyek '{$project->title}'"
                ]);
            }

            $project->update(['escrow_amount' => 0]);

            return true;
        });
    }

    /**
     * Simulation: Process a Top-up request.
     */
    public function processTopUp(User $user, float $amount)
    {
        return DB::transaction(function () use ($user, $amount) {
            $wallet = $user->wallets()->firstOrCreate(
                ['user_id' => $user->id, 'type' => 'cash'],
                ['balance' => 0]
            );

            $wallet->increment('balance', $amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'credit',
                'description' => "Top-up Tunai (Simulasi Admin)"
            ]);

            return true;
        });
    }
}
