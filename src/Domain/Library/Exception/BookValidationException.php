<?php

namespace App\Domain\Library\Exception;

class BookValidationException extends BookException
{
    public function __construct(string $message = 'unknown', int $code = 422, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book validation exception - %s', $message), $code, $previous);
    }
}
