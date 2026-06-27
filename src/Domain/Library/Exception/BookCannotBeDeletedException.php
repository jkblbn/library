<?php

namespace App\Domain\Library\Exception;

class BookCannotBeDeletedException extends BookException
{
    public function __construct(string $id, int $code = 422, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book with id "%s" cannot be deleted because it is currently borrowed', $id), $code, $previous);
    }
}