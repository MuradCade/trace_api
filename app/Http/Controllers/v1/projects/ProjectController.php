<?php

namespace App\Http\Controllers\v1\projects;

use App\Models\Project;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project = Project::where('user_id', Auth::id())->get();

        return $this->ok('Showing All Projects', $project);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'nullable',
            'icon_name' => 'nullable'
        ]);

        Project::create([
            'title' => $request->title,
            'content' => $request->content,
            'icon_name' => $request->icon_name,
            'user_id' => Auth::id()
        ]);

        return $this->ok('New Project created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::find($id);

        if (!$project) {
            $this->error('Project not found', 404);
        }
        if ($project->user_id != Auth::id()) {
            return $this->error('your are not allowed to view this project content', 403);
        }
        return $this->ok('Single project record', $project);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $project = Project::find($id);

        if (!$project) {
            return $this->error('Project not found', 404);
        }

        if ($project->user_id != Auth::id()) {
            return $this->error('your are not allowed to modify this project content', 403);
        }
        $request->validate([
            'title' => 'required',
            'content' => 'nullable',
            'icon_name' => 'nullable'
        ]);

        $project->update([
            'title' => $request->title,
            'content' => $request->content,
            'icon_name' => $request->icon_name,
        ]);
        return $this->ok('Project content updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->error('Project not found', 404);
        }

        if ($project->user_id != Auth::id()) {
            return $this->error('your are not allowed to delete this project content', 403);
        }

        $project->delete();
        return $this->ok('Project content deleted successfully');
    }
}
