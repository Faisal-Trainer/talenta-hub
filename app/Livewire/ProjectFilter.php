<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use Livewire\WithPagination;

class ProjectFilter extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $minPrice;
    public $maxPrice;

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
    ];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingCategory() { $this->resetPage(); }
    public function updatingMinPrice() { $this->resetPage(); }
    public function updatingMaxPrice() { $this->resetPage(); }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'minPrice', 'maxPrice']);
    }

    public function render()
    {
        $query = Project::where('status', 'published')
            ->where('is_recommendation', false);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        if ($this->minPrice) {
            $query->where('reward_cash', '>=', $this->minPrice);
        }

        if ($this->maxPrice) {
            $query->where('reward_cash', '<=', $this->maxPrice);
        }

        $projects = $query->latest()->paginate(6);
        $categories = Project::whereNotNull('category')->distinct()->pluck('category');

        return view('livewire.project-filter', [
            'projects' => $projects,
            'categories' => $categories
        ]);
    }
}
