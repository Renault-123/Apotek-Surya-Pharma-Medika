<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStock extends RuntimeException
{
    public function __construct(public string $medicine)
    {
        parent::__construct('Stok ' . $medicine . ' tidak mencukupi.');
    }
}
