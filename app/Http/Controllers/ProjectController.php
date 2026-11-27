<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('company')->get();

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('company');

        return view('projects.show', compact('project'));
    }

    public function create(Request $request)
{
        $companies = Company::all();
        $selectedCompany = $request->query('company_id');

        return view('projects.create', compact('companies', 'selectedCompany'));
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,in_progress,completed,cancelled',
            'type' => 'required|string|max:255',
            'expected_revenue' => 'required|numeric|min:0',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:low,medium,high',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Projekt został dodany.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,in_progress,completed,cancelled',
            'type' => 'required|string|max:255',
            'expected_revenue' => 'required|numeric|min:0',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:low,medium,high',
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Projekt został zaktualizowany.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projekt został usunięty.');
    }
}
