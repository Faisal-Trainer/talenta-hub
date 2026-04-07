<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TalentController extends Controller
{
    public function show(User $user)
    {
        // Make sure user is a talent
        if (!$user->hasRole('talent')) {
            abort(404);
        }

        $user->load('talentProfile');
        
        return view('pages.talents.show', compact('user'));
    }
}
