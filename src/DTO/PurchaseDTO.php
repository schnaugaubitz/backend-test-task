<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class PurchaseDTO extends CalculatePriceDTO
{
    #[Assert\NotBlank]
    #[Assert\Choice(['stripe', 'paypal'])]
    public string $paymentProcessor;
}