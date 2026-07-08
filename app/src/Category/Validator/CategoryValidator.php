<?php

namespace App\Category\Validator;

use App\Application\Abstract\AbstractValidator;
use App\Category\Repository\CategoryRepository;

class CategoryValidator extends AbstractValidator {
    public function __construct(array $data, CategoryRepository $table, ?int $id = null)
    {
        parent::__construct($data);
        $this->validator->rule('required', ['name', 'slug']);
        $this->validator->rule('lengthBetween', ['name', 'slug'], 5, 200);
        $this->validator->rule('slug', 'slug'); // Fait correspondre le slug a une règle de formatage (URL slug caractère a-z, 0-9,-,_) Cela vient de la class Validator  
        $this->validator->rule(function($field, $value) use ($table, $id) {
            return !$table->exists($field, $value, $id);
        }, ['slug', 'name'], 'Cette valeur est déjà utilisé');  
    }
}