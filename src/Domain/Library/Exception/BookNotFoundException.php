<?php

namespace App\Domain\Library\Exception;

class BookNotFoundException extends BookException
{
    public function __construct(string $id, int $code = 404, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book with serial number "%s" not found', $id), $code, $previous);
    }
}
