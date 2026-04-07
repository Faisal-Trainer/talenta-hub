<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\SystemEvent;
use Illuminate\Support\Facades\Auth;

class DirectInvite extends Component
{
    public $talent;
    public $projects = [];
    public $selectedProject;
    public $message;

    public function mount(User $talent)
    {
        $this->talent = $talent;
        
        // UMKM can only invite to their own published or draft projects
        if (Auth::user()->hasRole('umkm')) {
            $this->projects = Project::where('umkm_id', Auth::id())
                ->whereIn('status', ['published', 'draft'])
                ->get();
        }
    }

    public function sendInvite()
    {
        $this->validate([
            'selectedProject' => 'required|exists:projects,id',
            'message' => 'required|min:10',
        ]);

        $project = Project::find($this->selectedProject);

        // Create the application as a direct invite
        ProjectApplication::create([
            'project_id' => $this->selectedProject,
            'talent_id' => $this->talent->id,
            'status' => 'applied', // User asked for Direct to Talent, we mark it as direct
            'is_direct_invite' => true,
            'message' => $this->message,
        ]);

        // Dashboard Notification for Admin
        SystemEvent::create([
            'type' => 'direct_invite',
            'description' => "UMKM " . Auth::user()->name . " mengundang Talent " . $this->talent->name . " untuk proyek: " . $project->title,
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', 'Undangan berhasil dikirim ke ' . $this->talent->name);
        $this->reset(['selectedProject', 'message']);
    }

    public function render()
    {
        return view('livewire.direct-invite');
    }
}
