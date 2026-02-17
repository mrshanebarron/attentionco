<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return view('projects.index', [
            'projects' => Project::with('service')->latest()->get(),
        ]);
    }

    public function show(Project $project)
    {
        return view('projects.show', [
            'project' => $project->load(['service', 'testimonials']),
            'related' => Project::where('id', '!=', $project->id)->inRandomOrder()->take(2)->get(),
        ]);
    }
}
