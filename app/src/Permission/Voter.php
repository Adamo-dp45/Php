<?php

declare(strict_types=1);

namespace App\Permission;

interface Voter {

    /**
     * Permet d'indiquer si le voter va voté
     * @param string $permission
     * @param mixed $object
     * @return void
     */
    public function canVote(string $permission, $object = null): bool;

    /**
     * Permet de voter
     * @param UserInterface $user
     * @param string $permission
     * @param mixed $object
     * @return void
     */
    public function vote(UserInterface $user, string $permission, $object = null): bool;
}