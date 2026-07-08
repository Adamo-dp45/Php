<?php

    namespace App\Auth\Repository;

use App\Application\Abstract\AbstractRepository;
use App\Auth\Entity\User;

    final class UserRepository extends AbstractRepository {

        protected $table = "users";
        protected $class = User::class;

        public function create(User $user): void {
            $query = $this->pdo->prepare("INSERT INTO {$this->table}(username, email, password, sign_token) VALUES (:username, :email, :password, :sign_token)");
            $query->execute([
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'sign_token' => $user->getSignToken()
            ]);
            $user->setID($this->pdo->lastInsertId());
        }

        public function update(User $user): void
        {
            $query = $this->pdo->prepare("UPDATE {$this->table} SET username = :username WHERE id = :id");
            $query->execute([
                'id' => $user->getId(),
                'username' => $user->getUsername()
            ]);
        }

        /**
         * Insère le nombre tentatives échoués de l'utilisateur
         * @param int $user_id
         * @return void
         */
        public function unlockLogin(int $user_id): void
        {
            $query = $this->pdo->prepare("UPDATE users SET locked_until = NULL WHERE id = ?");
            $query->execute([$user_id]);
            $loginAttempts = $this->pdo->prepare("DELETE FROM login_attempts WHERE user_id = ?");
            $loginAttempts->execute([$user_id]);
        }

    }