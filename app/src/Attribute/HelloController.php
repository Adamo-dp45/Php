<?php

namespace App\Attribute;

use Deprecated;

#[Route('/api')]
class HelloController
{
    #[Route('/hello/{name}')]
    public function hello(string $name)
    {
        return "Hello";
    }

    #[Route('/goodbye/{name}', method: 'POST')]
    public function goodbye()
    {
        return "Goodbye";
    }
}