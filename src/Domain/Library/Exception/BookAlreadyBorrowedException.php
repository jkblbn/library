<?php

namespace App\Domain\Library\Exception;

class BookAlreadyBorrowedException extends BookException
{
    public function __construct(string $serialNumber, int $code = 422, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book with serial number "%s" is already borrowed', $serialNumber), $code, $previous);
    }
}