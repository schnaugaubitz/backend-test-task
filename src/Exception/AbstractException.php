<?php

namespace App\Exception;

use Exception;

abstract class AbstractException extends Exception
{
    private string $status;

    public function __construct(string $message, int $status = 422)
    {
        $this->status = $status;
        parent::__construct($message);
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}