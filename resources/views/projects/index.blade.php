
  <x-layout>
      <h1>Bienvenue sur la page project</h1>
   
        <a href="{{ route('projects.create') }}" class="italic text-slate-500">
            + Create a new Project
        </a>
     <ul class="mt-4 list-disc list-inside">
       @foreach ($projects as  $project )

        <li>
    <a class ="underline text-blue-800"href="{{ route('projects.show',$project->id)}}">
        {{ $project['title'] }}
    </a>
</li>
        
         
       @endforeach
     </ul>
</x-layout>