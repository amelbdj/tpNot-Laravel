  <x-layout>
    <div class="flex w-full max-w-xl mx-auto flex-col gap-4">
        {{-- <a href="{{ route('projects.index') }}" class="btn btn-primary">Back to Projects</a> --}}
 <a href="{{ route('projects.show', $project->id) }}" class="italic text-slate-500"><-- Back to the Project</a>
    <h1>Edit the project: {{ $project->title }}</h1>
    <form action="/projects" method="POST" class="space-y-6">
        @csrf
        <flux:input 
            label="titre du project"
            name="title"
            placeholder="Ex: My new Project"
            :value="old('title', $project->title)"
            />
        <flux:textarea
            label="Description du project"
            placeholder="Ex: This is a description of my project."
            name="description"

            > {{ old('description', $project->description) }}</flux:textarea>

        <flux:button type="submit" variant="primary">
            Update the project 
        </flux:button>
    </form>
</div>
</x-layout>