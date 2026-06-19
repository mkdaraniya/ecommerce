<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class InvalidOrderStatusException extends Exception
{
    public function __construct(string $message = 'Invalid order status transition', int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
        ], $this->getCode());
    }
}
