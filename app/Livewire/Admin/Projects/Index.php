<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;
    public $image = '';
    public $title = '';
    public $description = '';

    protected $rules = [
        'title' => 'required|min:3',
        'description' => 'required|min:10',
        'image' => 'nullable|image|max:2048'
    ];
    public function save()
    {
        try {

            // dd([
            //     'title' => $this->title,
            //     'description' => $this->description,
            // ]);

            Project::create([
                'title' => $this->title,
                'description' => $this->description,
            ]);
        } catch (\Exception $e) {

            dd(
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            );
        }
    }

    public function render()
    {
        return view('livewire.admin.projects.index', [
            'projects' => Project::latest()->get()
        ])->layout('layouts.app');
    }
}
