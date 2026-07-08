<?php

namespace App\Http\Api\Payment;

class PaymentAmountMissmatchException extends \Exception
{
    public function __construct(int $value, int $expected)
    {
        parent::__construct(sprintf('%s attendu est différent de %s', $expected, $value));
    }
}