<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Project;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ProjectApproval extends Component
{
    public function approve($projectId)
    {
        $project = Project::find($projectId);
        if ($project) {
            $project->update(['status' => 'published']);
            
            // Kirim email notifikasi ke UMKM
            if ($project->umkm) {
                \Illuminate\Support\Facades\Mail::to($project->umkm->email)->send(new \App\Mail\ProjectApproved($project));
            }
            
            session()->flash('message', 'Project berhasil disetujui dan email notifikasi telah dikirim ke UMKM.');
        }
    }

    public function render()
    {
        $projects = Project::with('umkm')->where('status', 'in review')->latest()->get();
        return view('livewire.admin.project-approval', compact('projects'));
    }
}
