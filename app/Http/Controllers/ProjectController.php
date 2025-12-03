<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }


    public function create()
    {
         return view('projects.create');
    }


    public function store(Request $request)
    {
    $validated = $request->validate([
    'title' => 'required|min:5|max:255',
    'description' => 'required|min:5|'
        ]);

    Project::create($validated);
    return redirect('/projects')->with('success', 'Project created successfully.');
    }


    public function show(Project $project)
    {
    $project->load('tasks');

    return view('projects.show', compact('project'));

    }


    public function edit(Project $project)
    {
        return view('projects.edit',compact('project'));
    }

   
    public function update(Request $request, Project $project)
    {
         $validated = $request->validate([
             'title' => 'required|min:5|max:255',
             'description' => 'required|min:5|'
         ]);    
         $project->update($validated);
    return redirect()->route('projects.show', $project)
 ->with('success', 'Project updated successfully.');
    }

    
    public function destroy(Project $project)
    {
        $project->delete();
return redirect('/projects')->with('success', 'Projet supprimé !');
    }
}
