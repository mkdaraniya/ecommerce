<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class InvalidCouponException extends Exception
{
    public function __construct(string $message = 'Invalid or expired coupon code', int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => ['coupon' => [$this->getMessage()]],
        ], $this->getCode());
    }
}
