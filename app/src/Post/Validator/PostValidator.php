<?php

namespace App\Post\Validator;

use App\Application\Abstract\AbstractValidator;
use App\Post\Repository\PostRepository;

class PostValidator extends AbstractValidator {

    public function __construct(array $data, PostRepository $table, ?int $postID = null, array $categories)
    {
        parent::__construct($data);
        $this->validator->rule('required', ['name', 'slug']);
        $this->validator->rule('lengthBetween', ['name', 'slug'], 5, 200);
        $this->validator->rule('slug', 'slug'); // Fait correspondre le slug a une règle de formatage (URL slug caractère a-z, 0-9,-,_) Cela vient de la class Validator  
        $this->validator->rule('image', 'image'); 
        $this->validator->rule('subset', 'categories_ids', array_keys($categories));
        $this->validator->rule(function($field, $value) use ($table, $postID) {
            return !$table->exists($field, $value, $postID);
        }, ['slug', 'name'], 'Cette valeur est déjà utilisé');  
    }

    /*
        private $data;
        private $validator;

        public function __construct(array $data, PostTable $table, ?int $postID = null)
        {
            $this->data = $data;
            Validator::lang('fr');
            $v = new Validator($this->data);
            $v->rule('required', ['name', 'slug']);
            $v->rule('lengthBetween', ['name', 'slug'], 5, 200);
            $v->rule('slug', 'slug');
            $v->rule(function($field, $value) use ($table, $postID) {
                return !$table->exists($field, $value, $postID);
            }, ['slug', 'name'], 'Cette valeur est déjà utilisé');  
            $this->validator = $v;
        }

        public function validate(): bool {
            return $this->validator->validate();
        }

        public function errors(): array {
            return $this->validator->errors();
        } 
    */
}