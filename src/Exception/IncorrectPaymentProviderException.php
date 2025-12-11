<?php

namespace App\Exception;

class IncorrectPaymentProviderException extends AbstractException
{
    public function __construct()
    {
        parent::__construct('Incorrect payment provider specified');
    }
}