<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        // If a project has no owner set, allow anyone (keeps demo data usable)
        if ($project->user_id === null) {
            return true;
        }

        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        if ($project->user_id === null) {
            return true;
        }

        return $user->id === $project->user_id;
    }
}
