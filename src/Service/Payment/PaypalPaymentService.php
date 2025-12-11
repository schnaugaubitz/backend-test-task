<?php

namespace App\Service\Payment;

use App\Exception\PaymentErrorException;
use Exception;
use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;

class PaypalPaymentService implements IPaymentService
{
    private PaypalPaymentProcessor $paypalPaymentProcessor;

    public function __construct()
    {
        $this->paypalPaymentProcessor = new PaypalPaymentProcessor();
    }

    public function processPayment(float $price): void
    {
        $price = (int)($price * 100);
        try {
            $this->paypalPaymentProcessor->pay($price);
        } catch (Exception $e) {
            throw new PaymentErrorException('Paypal', $e->getMessage());
        }
    }
}