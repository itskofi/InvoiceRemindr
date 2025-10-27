<?php

namespace App\Policies;

use App\Models\EmailTemplate;
use App\Models\User;

class EmailTemplatePolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EmailTemplate $emailTemplate): bool
    {
        // System templates can be viewed by anyone
        if ($emailTemplate->user_id === null) {
            return true;
        }

        // User can view their own templates
        return $user->id === $emailTemplate->user_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EmailTemplate $emailTemplate): bool
    {
        // Cannot update system templates
        if ($emailTemplate->user_id === null) {
            return false;
        }

        // User can update their own templates
        return $user->id === $emailTemplate->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EmailTemplate $emailTemplate): bool
    {
        // Cannot delete system templates
        if ($emailTemplate->user_id === null) {
            return false;
        }

        // User can delete their own templates
        return $user->id === $emailTemplate->user_id;
    }
}
