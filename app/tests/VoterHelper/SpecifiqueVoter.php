<?php

namespace App\Tests\VoterHelper;

use App\Permission\UserInterface;
use App\Permission\Voter;

class SpecifiqueVoter implements Voter {

    public function canVote(string $permission, $object = null): bool
    {
        return $permission === 'specific';
    }

    public function vote(UserInterface $user, string $permission, $object = null): bool
    {
        return true;
    }
}