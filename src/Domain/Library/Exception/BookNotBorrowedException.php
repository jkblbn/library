<?php

namespace App\Domain\Library\Exception;

class BookNotBorrowedException extends BookException
{
    public function __construct(string $id, int $code = 422, \Throwable|null $previous = null)
    {
        parent::__construct(sprintf('Book with id "%s" is not borrowed', $id), $code, $previous);
    }
}