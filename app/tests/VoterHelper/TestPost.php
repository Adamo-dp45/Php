<?php

namespace App\Tests\VoterHelper;

use App\Tests\VoterHelper\TestUser;

class TestPost {

    public function __construct(private TestUser $user)
    {
    }

    public function getAuthor(): TestUser
    {
        return $this->user;
    }
}