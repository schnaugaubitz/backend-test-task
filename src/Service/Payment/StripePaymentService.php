<?php

namespace App\Service\Payment;

use App\Exception\PaymentErrorException;
use Exception;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class StripePaymentService implements IPaymentService
{
    private StripePaymentProcessor $stripePaymentProcessor;

    public function __construct()
    {
        $this->stripePaymentProcessor = new StripePaymentProcessor();
    }

    public function processPayment(float $price): void
    {
        try {
            if (!$this->stripePaymentProcessor->processPayment($price)) {
                throw new Exception('Price is too small');
            }
        } catch (Exception $e) {
            throw new PaymentErrorException('Stripe', $e->getMessage());
        }
    }
}