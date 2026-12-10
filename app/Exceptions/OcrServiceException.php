<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class OcrServiceException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?int $httpStatus = null,
        public readonly ?string $problemCode = null,
        public readonly array $problem = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
