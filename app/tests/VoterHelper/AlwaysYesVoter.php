<?php

namespace App\Tests\VoterHelper;

use App\Permission\UserInterface;
use App\Permission\Voter;

class AlwaysYesVoter implements Voter {

    public function canVote(string $permission, $object = null): bool
    {
        return true;
    }

    public function vote(UserInterface $user, string $permission, $object = null): bool
    {
        return true;
    }

}