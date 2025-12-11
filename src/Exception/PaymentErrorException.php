<?php

namespace App\Exception;

class PaymentErrorException extends AbstractException
{
    public function __construct(string $processor, string $errorMessage)
    {
        parent::__construct("$processor payment error: $errorMessage");
    }
}