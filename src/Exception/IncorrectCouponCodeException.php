<?php

namespace App\Exception;

class IncorrectCouponCodeException extends AbstractException
{
    public function __construct()
    {
        parent::__construct('Incorrect coupon code specified');
    }
}