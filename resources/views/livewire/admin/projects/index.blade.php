<div>

    @if (session()->has('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <input type="text" wire:model.live="title" placeholder="Project Title">
        <textarea wire:model.live="description" placeholder="Project Description"></textarea>
        <button type="submit">
            Save Project
        </button>
    </form>

    <hr>

    @foreach ($projects as $project)
        <div>
            <h3>{{ $project->title }}</h3>
            <p>{{ $project->description }}</p>
        </div>
    @endforeach
</div>
