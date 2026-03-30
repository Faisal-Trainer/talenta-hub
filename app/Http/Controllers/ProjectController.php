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
}
