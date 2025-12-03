<x-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6 text-white">

        <!-- Retour à la liste des projets -->
        <div>
            <a href="{{ route('projects.index') }}" class="italic font-bold text-sky-400 hover:underline">
                ← Retour à la liste des projets
            </a>
        </div>

        <!-- Header projet -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white">{{ $project->title }}</h1>
                <p class="text-gray-300 mt-1">{{ $project->description }}</p>
            </div>
            <flux:button variant="primary">
                <a href="{{ route('projects.edit', $project->id) }}" class="italic font-bold">Modifier le projet</a>
            </flux:button>
        </div>

        <!-- Technologies -->
        @if(isset($project['technologies']) && count($project['technologies']) > 0)
            <div class="bg-gray-800 p-4 rounded-md">
                <h3 class="font-semibold mb-2 text-gray-200">Technologies utilisées :</h3>
                <ul class="list-disc list-inside space-y-1 text-gray-300">
                    @foreach ($project['technologies'] as $technologie)
                        <li>{{ $technologie }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Section Tâches -->
        <div class="space-y-4">
            <h2 class="text-2xl font-bold text-white">Tâches</h2>

            <!-- Formulaire pour ajouter une tâche -->
            <div class="bg-gray-800 p-4 rounded-md shadow-sm">
                <h3 class="font-semibold mb-2 text-gray-200">Ajouter une tâche</h3>
                <form method="POST" action="{{ route('tasks.store') }}" class="flex flex-col sm:flex-row gap-2 items-center">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <flux:input name="name" placeholder="Titre de la tâche" required class="flex-1 bg-gray-700 text-white border-gray-600" />
                    <flux:button type="submit" variant="primary">Ajouter</flux:button>
                </form>
            </div>

            <!-- Tâches à faire -->
            <div class="bg-gray-800 p-4 rounded-md shadow-sm">
                <h3 class="font-semibold mb-2 text-gray-200">À faire</h3>
                @if($project->tasks->where('is_done', 0)->count() > 0)
                    <ul class="space-y-2">
                        @foreach ($project->tasks->where('is_done', 0) as $task)
                            <li class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 p-2 border border-gray-700 rounded-md hover:bg-gray-700">
                                <span>{{ $task->name }}</span>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('tasks.toggle', $task->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" variant="primary">Marquer comme fait</flux:button>
                                    </form>
                                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</flux:button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-400 italic">Aucune tâche à faire pour le moment.</p>
                @endif
            </div>

            <!-- Tâches faites -->
            <div class="bg-gray-800 p-4 rounded-md shadow-sm">
                <h3 class="font-semibold mb-2 text-gray-200">Faites</h3>
                @if($project->tasks->where('is_done', 1)->count() > 0)
                    <ul class="space-y-2">
                        @foreach ($project->tasks->where('is_done', 1) as $task)
                            <li class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 p-2 border border-gray-700 rounded-md bg-gray-900">
                                <span class="line-through text-gray-400">{{ $task->name }}</span>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('tasks.toggle', $task->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" variant="primary">Marquer comme à faire</flux:button>
                                    </form>
                                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</flux:button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-400 italic">Aucune tâche accomplie pour le moment.</p>
                @endif
            </div>

        </div>
    </div>
</x-layout>

