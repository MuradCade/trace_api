<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->enum('task_status', ['todo', 'in_progress', 'completed'])->nullable()->default('todo');
            $table->enum('task_priority', ['low', 'medium', 'high'])->nullable()->default('low');
            $table->date('due_date')->nullable();
            $table->unsignedInteger('reminder_status')->nullable()->default(false);
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('milestone_id')->constrained('milestones')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
