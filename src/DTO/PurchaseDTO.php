<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class PurchaseDTO extends CalculatePriceDTO
{
    #[Assert\NotBlank]
    public string $paymentProcessor;
}