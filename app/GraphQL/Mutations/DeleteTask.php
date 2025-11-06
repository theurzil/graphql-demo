<?php

namespace App\GraphQL\Mutations;

use App\Models\Task;
use GraphQL\Error\Error;

class DeleteTask
{
    public function __invoke($rootValue, array $args)
    {
        $taskId = $args['id'];
        
        // Find the task
        $task = Task::find($taskId);
        
        // Custom error handling
        if (!$task) {
            throw new Error("Task with ID {$taskId} not found. Please check the ID and try again.");
        }
        
        // Store task data before deletion
        $deletedTask = $task->toArray();
        
        try {
            $task->delete();
            
            // Return the deleted task data
            return (object) $deletedTask;
            
        } catch (\Exception $e) {
            throw new Error("Failed to delete task: " . $e->getMessage());
        }
    }
}