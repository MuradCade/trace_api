<?php

namespace App\Http\Controllers\v1\Milestones;

use App\Models\Milestone;
use App\Models\Project;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MilestoneController
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Milestone::with('tasks:id') wont work laravel needs the foreign key to associate each task with milestone so we should write it like this
        // Milestone::with('task:id,milestone_id')
        $milestone = Milestone::with('tasks:id,content,task_status,milestone_id')->whereHas('project', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        return $this->ok('Showing All Milestones', $milestone);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $project_id)
    {

        $project = Project::find($project_id);

        if (!$project) {
            return $this->error('Project not found', 404);
        }
        if ($project->user_id != Auth::id()) {
            return $this->error('your are not allowed to create milestone for this project', 403);
        }


        $request->validate([
            'title' => 'required',
            'content' => 'nullable',
            'due_date' => 'nullable',
        ]);

        Milestone::create([
            'title' => $request->title,
            'content' => $request->content,
            'due_date' => $request->due_date,
            'project_id' => $project->id
        ]);

        return $this->ok('New Milestone created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string  $id)
    {
        // $milestone = Milestone::find($id); // this returns milestone and project data together
        // avoiding to load the projects data alongside the milestone data i will use whereHas
        $milestone = Milestone::whereHas('project', function ($query) {
            $query->where('user_id', Auth::id());
        })->find($id);

        if (!$milestone) {
            $this->error('Milestone not found', 404);
        }


        return $this->ok('Single milestone record', $milestone);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $milestone = Milestone::find($id);

        if (!$milestone) {
            $this->error('Milestone not found', 404);
        }
        if ($milestone->project->user_id != Auth::id()) {
            return $this->error('your are not allowed to update this project milestone', 403);
        }

        $request->validate([
            'title' => 'required',
            'content' => 'nullable',
            'due_date' => 'nullable',
        ]);

        $milestone->update([
            'title' => $request->title,
            'content' => $request->content,
            'due_date' => $request->due_date,
            'project_id' => $milestone->project->id
        ]);

        return $this->ok('Milestone content updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $milestone = Milestone::find($id);

        if (!$milestone) {
            $this->error('Milestone not found', 404);
        }
        if ($milestone->project->user_id != Auth::id()) {
            return $this->error('your are not allowed to delete this project milestone', 403);
        }

        $milestone->delete();
        return $this->ok('Milestone Content deleted successfully');
    }
}
