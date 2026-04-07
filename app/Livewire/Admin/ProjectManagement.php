<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectLifecycleService;

class ProjectManagement extends Component
{
    public $selectedTalent = [];

    public function reassign($projectId)
    {
        if (!isset($this->selectedTalent[$projectId])) {
            session()->flash('error', 'Silakan pilih Talent baru terlebih dahulu.');
            return;
        }

        $project = Project::findOrFail($projectId);
        $newTalent = User::findOrFail($this->selectedTalent[$projectId]);

        $service = app(ProjectLifecycleService::class);
        $service->adminReassign($project, $newTalent);

        session()->flash('success', "Proyek '{$project->title}' telah dialihkan ke {$newTalent->name}.");
    }

    public function render()
    {
        $activeProjects = Project::whereIn('status', ['in progress', 'revision_requested', 'pending review'])
            ->with(['umkm', 'talent'])
            ->latest()
            ->get();

        $talents = User::role('talent')->get();

        return view('livewire.admin.project-management', compact('activeProjects', 'talents'));
    }
}
