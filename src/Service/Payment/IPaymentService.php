<?php

namespace App\Service\Payment;

use App\Exception\PaymentErrorException;

interface IPaymentService
{
    /**
     * Summary of processPayment
     * @param float $price
     * @throws PaymentErrorException
     * @return void
     */
    public function processPayment(float $price): void;
}