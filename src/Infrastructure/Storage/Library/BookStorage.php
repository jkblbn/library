<?php

namespace App\Infrastructure\Storage\Library;

use App\Domain\Library\Dto\Book;
use App\Domain\Library\Exception\BookAlreadyExistsException;
use App\Domain\Library\Exception\BookNotFoundException;
use App\Domain\Library\Storage\BookStorageInterface;
use App\Infrastructure\Repository\Library\BookRepository;
use App\Infrastructure\Storage\Library\Factory\BookFactory;
use DateTimeImmutable;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

class BookStorage implements BookStorageInterface
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly BookFactory $bookFactory,
    ) {
    }

    /**
     * @return array<int, Book>
     */
    public function findAll(): array
    {
        return array_map(
            fn ($book) => $this->bookFactory->createDomainObjectFromEntity($book),
            $this->bookRepository->findAll(),
        );
    }

    public function findBySerialNumber(string $serialNumber): Book|null
    {
        $bookEntity = $this->bookRepository->findBySerialNumber($serialNumber);

        if (null === $bookEntity) {
            return null;
        }

        return $this->bookFactory->createDomainObjectFromEntity($bookEntity);
    }

    /**
     * @throws BookAlreadyExistsException
     */
    public function create(Book $book): Book
    {
        $bookEntity = $this->bookFactory->createEntityFromDomainObject($book);
        $this->entityManager->persist($bookEntity);

        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw new BookAlreadyExistsException($book->serialNumber);
        }

        return $this->bookFactory->createDomainObjectFromEntity($bookEntity);
    }

    public function remove(string $serialNumber): void
    {
        $bookEntity = $this->bookRepository->findBySerialNumber($serialNumber);

        if (null === $bookEntity) {
            return;
        }

        $bookEntity->setDeletedAt(new \DateTime());
        $this->entityManager->flush();
    }

    /**
     * @throws BookNotFoundException
     */
    public function borrow(string $serialNumber, string $libraryCardNumber): void
    {
        $bookEntity = $this->bookRepository->findBySerialNumber($serialNumber);

        if (null === $bookEntity) {
            throw new BookNotFoundException($serialNumber);
        }

        $bookEntity->isBorrowed = true;
        $bookEntity->borrowedAt = new DateTimeImmutable();
        $bookEntity->libraryCardNumber = $libraryCardNumber;

        $this->entityManager->flush();
    }

    /**
     * @throws BookNotFoundException
     */
    public function return(string $serialNumber): void
    {
        $bookEntity = $this->bookRepository->findBySerialNumber($serialNumber);

        if (null === $bookEntity) {
            throw new BookNotFoundException($serialNumber);
        }

        $bookEntity->isBorrowed = false;
        $bookEntity->borrowedAt = null;
        $bookEntity->libraryCardNumber = null;

        $this->entityManager->flush();
    }
}