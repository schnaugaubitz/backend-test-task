<?php

namespace App\Service\Payment;

interface IPaymentService
{
    public function processPayment(float $price): void;
}