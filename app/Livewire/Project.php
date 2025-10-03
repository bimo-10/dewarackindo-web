<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Project as ProjectModel;

class Project extends Component
{
    use WithPagination;

    public $selectedCategory = '';

    public function filterProjects($category)
    {
        $this->selectedCategory = $category;
        $this->resetPage();
    }

    public function render()
    {
        $query = ProjectModel::where('is_active', true);

        // Apply category filter
        if ($this->selectedCategory) {
            $query->where('project_type', 'like', '%' . $this->selectedCategory . '%');
        }

        $projects = $query->latest('completion_date')
            ->paginate(9);

        return view('livewire.project', compact('projects'));
    }
}
