<?php

namespace App\Exception;

class PaymentErrorException extends AbstractException
{
    public function __construct(string $provider, string $errorMessage)
    {
        parent::__construct("$provider payment error: $errorMessage");
    }
}