<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('creator');
        return view('projects.show', compact('project'));
    }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'required|string|unique:projects,slug',
                'description' => 'required|string',
                'url' => 'nullable|url',
                'technologies' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('projects', 'public');
            }

            Project::create($validated);

            return redirect()->route('projects.index')->with('success', 'Project created successfully.');
        }

}
