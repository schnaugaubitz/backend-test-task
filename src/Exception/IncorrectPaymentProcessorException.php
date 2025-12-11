<?php

namespace App\Exception;

class IncorrectPaymentProcessorException extends AbstractException
{
    public function __construct()
    {
        parent::__construct('Incorrect payment processor specified');
    }
}