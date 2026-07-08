<?php

namespace App\Tests\VoterHelper;

use App\Permission\UserInterface;
use App\Permission\Voter;
use RuntimeException;

class AuthorVoter implements Voter {

    public const EDIT = 'edit';

    public function canVote(string $permission, $subject = null): bool
    {
        return $permission === self::EDIT && $subject instanceof TestPost;
    }

    public function vote(UserInterface $user, string $permission, $subject = null): bool
    {
        if(!$subject instanceof TestPost) {
            throw new RuntimeException('Le sujet doit être une instance de ' . TestPost::class);
        }

        return $subject->getAuthor() === $user;
    }

}