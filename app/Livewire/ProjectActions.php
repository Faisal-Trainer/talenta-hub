<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Services\ProjectLifecycleService;
use Illuminate\Support\Facades\Auth;

class ProjectActions extends Component
{
    public $project;
    public $revisionNote = '';
    public $showRevisionModal = false;

    public function mount(Project $project)
    {
        $this->project = $project;
    }

    public function finishProject()
    {
        // UMKM marks project as finished (pending review)
        $this->project->update(['status' => 'pending review']);
        $this->project = $this->project->fresh();
        
        session()->flash('success', 'Proyek telah ditandai selesai. Menunggu konfirmasi akhir atau revisi.');
    }

    public function acceptAndPayout()
    {
        $service = app(ProjectLifecycleService::class);
        $service->complete($this->project);
        $this->project = $this->project->fresh();

        session()->flash('success', 'Proyek resmi selesai! Dana telah dikirim ke Talent.');
    }

    public function requestRevision()
    {
        $service = app(ProjectLifecycleService::class);
        $service->requestRevision($this->project);
        $this->project = $this->project->fresh();
        $this->showRevisionModal = false;

        session()->flash('success', 'Permintaan revisi telah dikirim ke Talent.');
    }

    public function refuseRevision()
    {
        $service = app(ProjectLifecycleService::class);
        $service->refuseRevisionAndRepost($this->project);
        $this->project = $this->project->fresh();

        session()->flash('error', 'Anda telah menolak revisi. Proyek dilepas dan akan dikerjakan talent lain.');
    }

    public function render()
    {
        return view('livewire.project-actions');
    }
}
