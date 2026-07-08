<?php

namespace App\Permission;

final class ConsoleDebugger implements PermissionDebugger {

    public function debug(Voter $voter, bool $vote, string $permission, UserInterface $user, $subject): void
    {
        $className = get_class($voter);
        $vote = $vote ? "\e[32myes\e[0m" : "\e[31mno\e[0m";
        file_put_contents('php://stdout', "\e[34m$className : \e[37m $vote on $permission\n"); // Si on veut afficher en console plutôt que de l'écrire dans un fichier
    }
}