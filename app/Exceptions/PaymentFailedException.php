<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class PaymentFailedException extends Exception
{
    public function __construct(string $message = 'Payment processing failed', int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => ['payment' => [$this->getMessage()]],
        ], $this->getCode());
    }
}
