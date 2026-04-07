<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();
        $user->load(['talentProfile', 'umkmProfile', 'wallets', 'talentProfile.user', 'umkmProfile.user']);
        
        $projects = match(true) {
            $user->hasRole('umkm') => \App\Models\Project::where('umkm_id', $user->id)->withCount('applications')->latest()->take(5)->get(),
            $user->hasRole('talent') => \App\Models\Project::where('status', 'published')->latest()->take(5)->get(),
            default => collect([]),
        };

        if ($user->hasRole('talent')) {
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
    
    // Map /project to the controller
    Route::get('/project', [\App\Http\Controllers\ProjectController::class, 'index'])->name('project');
    Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index'])->name('projects.index');
    
    // UMKM Routes for Projects
    Route::middleware(['can:create-projects'])->group(function () {
        Route::get('/projects/create', [\App\Http\Controllers\ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [\App\Http\Controllers\ProjectController::class, 'store'])->name('projects.store');
    });

    // Admin Routes
    Route::middleware(['can:approve-projects'])->group(function () {
        Route::get('/admin/projects/pending', \App\Livewire\Admin\ProjectApproval::class)->name('admin.projects.pending');
    });

    Route::middleware([\App\Http\Middleware\CheckAdminRole::class])->group(function () {
        Route::get('/admin/users', \App\Livewire\Admin\UserList::class)->name('admin.users.index');
    });

    // Talent Profile Route
    Route::get('/talents/{user}', [\App\Http\Controllers\TalentController::class, 'show'])->name('talents.show');

    // Exam System Route
    Route::get('/exams/{exam}', [\App\Http\Controllers\ExamController::class, 'show'])->name('exams.show');
});
