<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('umkm', 'applications')
            ->where('status', 'published')
            ->latest()
            ->paginate(9);
            
        return view('pages.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('pages.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'reward_cash' => 'nullable|numeric|min:0',
        ]);

        Project::create([
            'umkm_id' => \Illuminate\Support\Facades\Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'reward_cash' => $validated['reward_cash'] ?? 0,
            'reward_merit' => 0,
            'status' => 'in review',
        ]);

        return redirect()->route('dashboard')->with('success', 'Project berhasil diajukan dan sedang menunggu moderasi oleh Admin.');
    }
}
