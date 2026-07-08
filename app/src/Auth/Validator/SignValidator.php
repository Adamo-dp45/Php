<?php

    namespace App\Auth\Validator;

use App\Application\Abstract\AbstractValidator;
use App\Auth\Repository\UserRepository;

    class SignValidator extends AbstractValidator {

        public $password;
        public $password_repeat;

        public function __construct(array $data, UserRepository $userTable)
        {
            parent::__construct($data);
            $this->validator->rule('required', ['username', 'email', 'password', 'password_repeat']);
            $this->validator->rule('lengthBetween', 'email', 2, 151);
            $this->validator->rule('regex', 'username', '/^[a-zA-Z0-9_]+$/'); // Numéro /^(0[1-9]|2[1-7])[0-9]{8}$/
            $this->validator->rule('email', 'email');
            $this->validator->rule('lengthMin', ['password', 'password_repass'], 4);
            $this->validator->rule(function($field, $value) use ($userTable) {
                return !$userTable->exists($field, $value);
            }, ['email', 'username'], 'Valeur est déjà utilisé');
           $this->validator->rule(function() {
                return $this->password === $this->password_repeat;
            }, ['password', 'password_repeat'], 'Les mot de passe doivent être identiques');
            # $this->validator->rule('equals', ['password', 'password_repeat'], 'au champ confirmation');
        }

    }