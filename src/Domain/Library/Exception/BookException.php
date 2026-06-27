<?php

namespace App\Domain\Library\Exception;

class BookException extends \Exception
{
    public function __construct(string $message = 'Book exception', int $code = 500, \Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
