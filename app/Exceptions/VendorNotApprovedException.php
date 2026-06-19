<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class VendorNotApprovedException extends Exception
{
    public function __construct(string $message = 'Vendor account is not approved', int $code = 403, ?Throwable $previous = null)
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
