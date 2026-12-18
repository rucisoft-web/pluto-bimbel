<?php

namespace App\Support;

use RuntimeException;

/** Galat aturan bisnis dengan kode stabil untuk API JSON. */
class DomainError extends RuntimeException
{
    public function __construct(public string $errorCode, string $message, public int $status = 422, public array $fieldErrors = [])
    {
        parent::__construct($message);
    }
}
