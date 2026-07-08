<?php

namespace App\Attribute;

use Attribute;
/*
    - 'TARGET_METHOD' pour indiquer que seule les méthodes pourront être annotées
    - 'TARGET_CLASS' !! avoir comme cible une class
*/
#[Attribute(Attribute::TARGET_METHOD|Attribute::TARGET_CLASS)] // | Autre target
class Route
{
    public function __construct(private string $path, private string $method = 'GET')
    {
    }

    public function getPath()
    {
        return $this->path;
    }

    public function getMethod()
    {
        return $this->method;
    }
}