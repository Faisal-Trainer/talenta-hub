<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Models\SystemEvent;
use Illuminate\Support\Facades\Auth;
use App\Services\FinanceService;

class ProjectLifecycleService
{
    protected $finance;

    public function __construct(FinanceService $finance)
    {
        $this->finance = $finance;
    }

    /**
     * Create a standard UMKM project draft (Option A).
     */
    public function createUmkmDraft(array $data)
    {
        return Project::create([
            'umkm_id' => Auth::id(),
            'created_by_id' => Auth::id(),
            'title' => $data['title'],
            'description' => $data['description'],
            'reward_cash' => $data['reward_cash'] ?? 0,
            'reward_merit' => $data['reward_merit'] ?? 0,
            'status' => 'in review',
            'is_recommendation' => false,
        ]);
    }

    /**
     * Create an Admin recommendation for an UMKM (Option B).
     */
    public function createAdminRecommendation(User $umkm, array $data)
    {
        return Project::create([
            'umkm_id' => $umkm->id,
            'created_by_id' => Auth::id(),
            'title' => $data['title'],
            'description' => $data['description'],
            'reward_cash' => $data['reward_cash'] ?? 0,
            'reward_merit' => $data['reward_merit'] ?? 0,
            'status' => 'draft',
            'is_recommendation' => true,
        ]);
    }

    /**
     * Publish a project.
     */
    public function publish(Project $project)
    {
        $project->update(['status' => 'published']);
        return $project;
    }

    /**
     * Hire a talent and lock funds.
     */
    public function hire(Project $project, User $talent)
    {
        // 1. Lock Funds in Escrow
        $this->finance->lockFunds($project);
        
        // 2. Assign Talent and Update Status
        $project->update([
            'talent_id' => $talent->id,
            'status' => 'in progress'
        ]);

        SystemEvent::create([
            'type' => 'hired',
            'description' => "UMKM telah merekrut {$talent->name} untuk proyek '{$project->title}'. Dana dikunci di Escrow.",
            'metadata' => ['project_id' => $project->id, 'talent_id' => $talent->id]
        ]);

        return $project;
    }

    /**
     * Complete project and payout funds.
     */
    public function complete(Project $project)
    {
        // 1. Release Funds to Talent
        $this->finance->releaseFunds($project);

        // 2. Finalize Status
        $project->update(['status' => 'completed']);

        SystemEvent::create([
            'type' => 'project_completed',
            'description' => "Proyek '{$project->title}' Selesai. Payout dikirim ke Talent.",
            'metadata' => ['project_id' => $project->id, 'talent_id' => $project->talent_id]
        ]);

        return $project;
    }

    /**
     * Request a revision.
     */
    public function requestRevision(Project $project)
    {
        $project->update(['status' => 'revision_requested']);

        SystemEvent::create([
            'type' => 'revision_requested',
            'description' => "UMKM meminta revisi untuk proyek '{$project->title}'.",
            'metadata' => ['project_id' => $project->id]
        ]);

        return $project;
    }

    /**
     * Talent refuses revision (Logic A: Auto-repost).
     */
    public function refuseRevisionAndRepost(Project $project)
    {
        $oldTalent = $project->talent;
        
        $project->update([
            'talent_id' => null,
            'status' => 'published'
        ]);

        SystemEvent::create([
            'type' => 'revision_refused',
            'description' => "Talent {$oldTalent->name} menolak revisi. Proyek '{$project->title}' dipublikasikan ulang.",
            'metadata' => ['project_id' => $project->id, 'old_talent_id' => $oldTalent->id]
        ]);

        return $project;
    }

    /**
     * Admin manually reassigns talent (Logic B).
     */
    public function adminReassign(Project $project, User $newTalent)
    {
        $project->update([
            'talent_id' => $newTalent->id,
            'status' => 'in progress'
        ]);

        SystemEvent::create([
            'type' => 'admin_reassign',
            'description' => "Admin menunjuk {$newTalent->name} sebagai talent pengganti untuk proyek '{$project->title}'.",
            'metadata' => ['project_id' => $project->id, 'new_talent_id' => $newTalent->id]
        ]);

        return $project;
    }
}
