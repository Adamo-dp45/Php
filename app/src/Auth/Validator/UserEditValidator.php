<?php

    namespace App\Auth\Validator;

use App\Application\Abstract\AbstractValidator;
use App\Auth\Repository\UserRepository;

    class UserEditValidator extends AbstractValidator {

        public function __construct(array $data, UserRepository $userTable, int $user_id)
        {
            parent::__construct($data);
            $this->validator->rule('required', ['username']);
            $this->validator->rule('regex', 'username', '/^[a-zA-Z0-9_]+$/');
        }

    }