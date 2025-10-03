<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;

class ProjectDetail extends Component
{
    public Project $project;

    public function mount($slug)
    {
        $this->project = Project::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Increment views if needed
        $this->project->increment('views');
    }

    public function render()
    {
        $relatedProjects = Project::where('id', '!=', $this->project->id)
            ->where('is_active', true)
            ->limit(3)
            ->get();

        return view('livewire.project-detail', compact('relatedProjects'));
    }
}
