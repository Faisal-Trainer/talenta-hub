<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:talent,umkm'],
            'headline' => ['nullable', 'required_if:role,talent', 'string', 'max:255'],
            'brand_name' => ['nullable', 'required_if:role,umkm', 'string', 'max:255'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'whatsapp_number' => $input['whatsapp_number'],
        ]);

        $user->assignRole($input['role']);

        if ($input['role'] === 'talent') {
            \App\Models\TalentProfile::create([
                'user_id' => $user->id,
                'headline' => $input['headline'] ?? null
            ]);
        } else {
            \App\Models\UmkmProfile::create([
                'user_id' => $user->id,
                'brand_name' => $input['brand_name'] ?? null
            ]);
        }

        \App\Models\Wallet::create(['user_id' => $user->id, 'type' => 'merit', 'balance' => 100]);
        \App\Models\Wallet::create(['user_id' => $user->id, 'type' => 'cash', 'balance' => 0]);

        return $user;
    }
}
