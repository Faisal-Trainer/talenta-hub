<?php

namespace App\Livewire\Auth;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class VerifyEmailOtp extends Component
{
    public $otp;
    public $message;

    protected $rules = [
        'otp' => 'required|numeric|digits:6',
    ];

    public function verify()
    {
        $this->validate();

        $user = Auth::user();

        if ($user->verifyOtp($this->otp)) {
            session()->flash('success', 'Email berhasil diverifikasi.');
            return redirect()->intended(config('fortify.home'));
        }

        $this->addError('otp', 'Kode OTP tidak valid atau sudah kedaluwarsa.');
    }

    public function resend()
    {
        $user = Auth::user();

        // Optional: Add manual throttle check here if not using built-in rate limiting
        $user->sendEmailVerificationNotification();

        session()->flash('status', 'verification-link-sent');
        $this->message = 'Kode OTP baru telah dikirim ke email Anda.';
    }

    public function render()
    {
        return view('livewire.auth.verify-email-otp');
    }
}
