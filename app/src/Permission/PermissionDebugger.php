<?php

declare(strict_types=1);

namespace App\Permission;

interface PermissionDebugger {

    public function debug(Voter $voter, bool $vote, string $permission, UserInterface $user, $subject): void;
}