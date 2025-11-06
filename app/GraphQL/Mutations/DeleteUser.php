<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use GraphQL\Error\Error;
use Nuwave\Lighthouse\Exceptions\ValidationException;

class DeleteUser
{
    public function __invoke($rootValue, array $args)
    {
        $userId = $args['id'];
        
        // Find the user
        $user = User::find($userId);
        
        // Custom error handling
        if (!$user) {
            throw new Error("User with ID {$userId} not found. Please check the ID and try again.");
        }
        
        // Check if user has tasks
        $taskCount = $user->tasks()->count();
        if ($taskCount > 0) {
            throw new Error("Cannot delete user {$user->name} - they have {$taskCount} task(s). Delete their tasks first or reassign them to another user.");
        }
        
        // Store user data before deletion
        $deletedUser = $user->toArray();
        
        try {
            $user->delete();
            
            // Return the deleted user data
            return (object) $deletedUser;
            
        } catch (\Exception $e) {
            throw new Error("Failed to delete user: " . $e->getMessage());
        }
    }
}