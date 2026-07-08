<?php

namespace App\Tests\VoterHelper;

use App\Permission\UserInterface;
use App\Permission\Voter;

class AlwaysNoVoter implements Voter {

    public function canVote(string $permission, $object = null): bool
    {
        return true; // Oui éffectivement je peux voter
    }

    public function vote(UserInterface $user, string $permission, $object = null): bool
    {
        return false;
    }

}