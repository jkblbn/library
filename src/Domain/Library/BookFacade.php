<?php

namespace App\Domain\Library;

use App\Domain\Library\Dto\Book;
use App\Domain\Library\Exception\BookAlreadyBorrowedException;
use App\Domain\Library\Exception\BookCannotBeDeletedException;
use App\Domain\Library\Exception\BookNotBorrowedException;
use App\Domain\Library\Exception\BookNotFoundException;
use App\Domain\Library\Storage\BookStorageInterface;
use App\Domain\Library\ValueObject\LibraryCardNumber;

class BookFacade
{
    public function __construct(
        private readonly BookStorageInterface $booksStorage,
    ) {
    }

    /**
     * @return array<int, Book>
     */
    public function getBooks(): array
    {
        return $this->booksStorage->findAll();
    }

    /**
     * @throws BookNotFoundException
     */
    public function getBook(string $serialNumber): Book
    {
        $book = $this->booksStorage->findBySerialNumber($serialNumber);

        if (null === $book) {
            throw new BookNotFoundException($serialNumber);
        }

        return $book;
    }

    public function createBook(Book $book): Book
    {
        return $this->booksStorage->create($book);
    }

    /**
     * @throws BookNotFoundException
     * @throws BookCannotBeDeletedException
     */
    public function deleteBook(string $serialNumber): void
    {
        $book = $this->getBook($serialNumber);

        if ($book->isBorrowed) {
            throw new BookCannotBeDeletedException($serialNumber);
        }

        $this->booksStorage->remove($serialNumber);
    }

    /**
     * @throws BookNotFoundException
     * @throws BookAlreadyBorrowedException
     */
    public function borrowBook(string $serialNumber, LibraryCardNumber $libraryCardNumber): void
    {
        $book = $this->getBook($serialNumber);

        if ($book->isBorrowed) {
            throw new BookAlreadyBorrowedException($serialNumber);
        }

        $this->booksStorage->borrow($serialNumber, $libraryCardNumber->getValue());
    }

    /**
     * @throws BookNotFoundException
     * @throws BookNotBorrowedException
     */
    public function returnBook(string $serialNumber): void
    {
        $book = $this->getBook($serialNumber);

        if (!$book->isBorrowed) {
            throw new BookNotBorrowedException($serialNumber);
        }

        $this->booksStorage->return($serialNumber);
    }
}