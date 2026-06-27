<?php

namespace App\Domain\Library\Exception;

class BookAlreadyExistsException extends BookException
{
    public function __construct(string $id, int $code = 409, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book with id "%s" already exists', $id), $code, $previous);
    }
}