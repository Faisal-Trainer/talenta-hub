<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class CreateRecommendation extends Component
{
    public $umkm_id;
    public $title;
    public $description;
    public $reward_cash = 0;
    public $reward_merit = 100;

    protected $rules = [
        'umkm_id' => 'required|exists:users,id',
        'title' => 'required|string|max:255',
        'description' => 'required|string|min:20',
        'reward_cash' => 'nullable|numeric|min:0',
        'reward_merit' => 'nullable|integer|min:0',
    ];

    public function createRecommendation()
    {
        $this->validate();

        Project::create([
            'umkm_id' => $this->umkm_id,
            'created_by_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'reward_cash' => $this->reward_cash ?? 0,
            'reward_merit' => $this->reward_merit ?? 0,
            'status' => 'draft',
            'is_recommendation' => true,
        ]);

        session()->flash('success', 'Rekomendasi proyek berhasil dibuat untuk UMKM.');
        $this->reset(['umkm_id', 'title', 'description', 'reward_cash', 'reward_merit']);
    }

    public function render()
    {
        $umkms = User::role('umkm')->get();
        return view('livewire.admin.create-recommendation', compact('umkms'));
    }
}
