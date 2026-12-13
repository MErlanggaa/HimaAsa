<?php

namespace App\Policies;

use App\Models\User;

class WebsiteContentPolicy
{
    public function manage(User $user): bool
    {
        return $user->canManageWebsite();
    }
}
