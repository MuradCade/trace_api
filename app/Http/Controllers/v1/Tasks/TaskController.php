<?php

namespace App\Http\Controllers\v1\Tasks;

use App\Models\Milestone;
use App\Models\Task;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = Task::whereHas('project', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        return $this->ok('Showing All Tasks', $task);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $milestone_id)
    {
        $milestone = Milestone::whereHas('project', function ($query) {
            $query->where('user_id', Auth::id());
        })->find($milestone_id);

        if (!$milestone) {
            return $this->error('You are not allowed to create task for this milestone', 403);
        }



        $request->validate(
            [
                'content' => 'required',
                'task_status' => 'in:todo,in_progress,completed',
                'task_priority' => 'in:low,medium,high',
                'due_date' => 'nullable'
            ],
            [
                'task_status.in' => 'task_status can be set to  (todo,in_progress,completed)',
                'task_priority.in' => 'task_priority can be set to (low,medium,hight)'
            ]
        );

        Task::create([
            'content' => $request->content,
            'task_status' => $request->task_status,
            'task_priority' => $request->task_priority,
            'due_date' => $request->due_date,
            'project_id' => $milestone->project->id,
            'milestone_id' => $milestone->id
        ]);

        return $this->ok('New task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::with(['project:id,title', 'milestone:id,title,project_id'])->find($id);

        if (!$task) {
            return $this->error('Task not found', 404);
        }
        // dd([$task->project->id, $task->milestone->project_id]);
        if ($task->project_id != $task->milestone->project_id) {
            return $this->error('You are  not allowed to view this task', 404);
        }
        return $this->ok('Single task record', $task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->error('Task not found', 404);
        }
        if ($task->project_id != $task->milestone->project_id) {
            return $this->error('your are not allowed to update this task', 403);
        }


        $request->validate(
            [
                'content' => 'required',
                'task_status' => 'in:todo,in_progress,completed',
                'task_priority' => 'in:low,medium,high',
                'due_date' => 'nullable'
            ],
            [
                'task_status.in' => 'task_status can be set to  (todo,in_progress,completed)',
                'task_priority.in' => 'task_priority can be set to (low,medium,hight)'
            ]
        );

        $task->update([
            'content' => $request->content,
            'task_status' => $request->task_status,
            'task_priority' => $request->task_priority,
            'due_date' => $request->due_date,
        ]);

        return $this->ok('Task content updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->error('Task not found', 404);
        }
        if ($task->project_id != $task->milestone->project_id) {
            return $this->error('your are not allowed to delete this task', 403);
        }

        $task->delete();
        return $this->ok('Task Content deleted successfully');
    }
}
