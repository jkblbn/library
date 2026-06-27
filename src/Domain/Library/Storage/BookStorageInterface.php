<?php

namespace App\Domain\Library\Storage;

use App\Domain\Library\Dto\Book;

interface BookStorageInterface
{
    /**
     * @return array<int, Book>
     */
    public function findAll(): array;

    public function findBySerialNumber(string $serialNumber): Book|null;

    public function create(Book $book): Book;

    public function remove(string $serialNumber): void;

    public function borrow(string $serialNumber, string $libraryCardNumber): void;

    public function return(string $serialNumber): void;
}