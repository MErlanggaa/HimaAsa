<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Models\User;

class ElectionPolicy
{
    public function manageElection(User $user): bool
    {
        return $user->canManageElection();
    }

    public function deleteCandidate(User $user, Candidate $candidate): bool
    {
        if (! $user->canManageElection()) {
            return false;
        }

        return $candidate->electionPeriod->allowsCandidateDeletion();
    }

    public function managePeriod(User $user, ElectionPeriod $period): bool
    {
        return $user->canManageElection();
    }
}
