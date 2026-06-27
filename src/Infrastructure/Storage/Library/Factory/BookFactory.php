<?php

namespace App\Infrastructure\Storage\Library\Factory;

use App\Domain\Library\Dto\Book;
use App\Infrastructure\Entity\Library\Book as BookEntity;

class BookFactory
{
    public function createEntityFromDomainObject(Book $book): BookEntity
    {
        return new BookEntity(
            serialNumber: $book->serialNumber,
            title: $book->title,
            author: $book->author,
        );
    }

    public function createDomainObjectFromEntity(BookEntity $bookEntity): Book
    {
        return new Book(
            serialNumber: $bookEntity->serialNumber,
            title: $bookEntity->title,
            author: $bookEntity->author,
            isBorrowed: $bookEntity->isBorrowed,
            borrowedAt: $bookEntity->borrowedAt,
            libraryCardNumber: $bookEntity->libraryCardNumber,
        );
    }
}