<x-layout>
    <div class="flex w-full max-w-xl mx-auto flex-col gap-4">

        <a href="{{ route('projects.show', $project->id) }}" class="italic text-slate-500">
            <-- Back to the Project
        </a>

        <h1>Edit the project: {{ $project->title }}</h1>

        <flux:separator />

       
        <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-6">
            @method('PUT')
            @csrf

            <flux:input 
                label="titre du projet"
                name="title"
                placeholder="Ex: My new Project"
                :value="old('title', $project->title)"
            />

            <flux:textarea
                label="Description du projet"
                name="description"
            >{{ old('description', $project->description) }}</flux:textarea>

            <flux:button type="submit" variant="primary">
                Update the project
            </flux:button>
        </form>

        
        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="space-y-6">
            @method('DELETE')
            @csrf

            <flux:button type="submit" variant="primary">
                Delete the project
            </flux:button>
        </form>

    </div>
</x-layout>
