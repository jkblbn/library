<?php

namespace App\Infrastructure\Repository\Library;

use App\Infrastructure\Entity\Library\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function findBySerialNumber(string $serialNumber): Book|null
    {
        return $this->findOneBy(['serialNumber' => $serialNumber]);
    }
}