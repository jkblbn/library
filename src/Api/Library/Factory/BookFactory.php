<?php

namespace App\Api\Library\Factory;

use App\Api\Library\Dto\Book as HttpBook;
use App\Api\Library\Dto\CreateBook;
use App\Domain\Library\Dto\Book;

class BookFactory
{
    public function createDomainObjectFromHttp(HttpBook $book): Book
    {
        return new Book(
            serialNumber: $book->serialNumber,
            title: $book->title,
            author: $book->author,
        );
    }

    public function createDomainObjectFromHttpCreate(CreateBook $book): Book
    {
        return new Book(
            serialNumber: $book->serialNumber,
            title: $book->title,
            author: $book->author,
        );
    }

    public function createHttpObjectFromDomain(Book $book): HttpBook
    {
        return new HttpBook(
            serialNumber: $book->serialNumber,
            title: $book->title,
            author: $book->author,
            isBorrowed: $book->isBorrowed,
            borrowedAt: $book->borrowedAt,
            libraryCardNumber: $book->libraryCardNumber,
        );
    }
}