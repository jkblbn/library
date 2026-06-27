<?php

namespace App\Domain\Library\Dto;

use DateTimeImmutable;

class Book
{
    public function __construct(
        public readonly string $serialNumber,
        public readonly string $title,
        public readonly string $author,
        public readonly bool $isBorrowed = false,
        public readonly DateTimeImmutable|null $borrowedAt = null,
        public readonly string|null $libraryCardNumber = null,
    ) {
    }
}