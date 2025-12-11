<?php

namespace App\Exception;

class ProductNotFoundException extends AbstractException
{
    public function __construct()
    {
        parent::__construct('Specified product not found', 404);
    }
}