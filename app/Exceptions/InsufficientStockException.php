<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class InsufficientStockException extends Exception
{
    public function __construct(string $message = 'Insufficient stock available', int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => ['stock' => [$this->getMessage()]],
        ], $this->getCode());
    }
}
