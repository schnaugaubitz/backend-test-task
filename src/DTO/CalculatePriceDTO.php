<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CalculatePriceDTO
{
    #[Assert\NotBlank]
    #[Assert\GreaterThan(0)]
    public int $product;

    #[Assert\NotBlank]
    #[Assert\Regex('/^((DE\d{9})|(IT\d{11})|(GR\d{9})|(FR[A-Z]{2}\d{9}))$/')]
    public string $taxNumber;

    public ?string $couponCode = null;
}