<?php

use Illuminate\Support\Facades\Route;
use app\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $user->load(['talentProfile', 'umkmProfile', 'wallets', 'talentProfile.user', 'umkmProfile.user']);
        
        $projects = [];
        if ($user->role === 'umkm') {
            $projects = \App\Models\Project::where('umkm_id', $user->id)->withCount('applications')->latest()->take(5)->get();
        } else if ($user->role === 'talent') {
            $projects = \App\Models\Project::where('status', 'published')->latest()->take(5)->get();
            $myApplications = \App\Models\ProjectApplication::where('talent_id', $user->id)->with('project')->take(5)->get();
        }

        return view('dashboard', [
            'user' => $user,
            'projects' => $projects,
            'myApplications' => $myApplications ?? collect(),
            'benefits' => \App\Models\Benefit::all(),
        ]);
    })->name('dashboard');

    Route::get('/about', function () {
        return view('pages.about');
    })->name('about');
    Route::get('/project', function () {
        return view('pages.projects.index');
    })->name('project');
    Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index'])->name('projects.index');
});
