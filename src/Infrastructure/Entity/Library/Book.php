<?php

namespace App\Infrastructure\Entity\Library;

use App\Infrastructure\Repository\Library\BookRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: BookRepository::class)]
#[ORM\Table(name: 'book')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt')]
class Book
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\Column(type: 'uuid')]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    public Uuid $id;

    #[ORM\Column(type: 'string', length: 6)]
    public string $serialNumber;

    #[ORM\Column(type: 'string', length: 255)]
    public string $title;

    #[ORM\Column(type: 'string', length: 255)]
    public string $author;

    #[ORM\Column(type: 'boolean')]
    public bool $isBorrowed = false;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    public DateTimeImmutable|null $borrowedAt = null;

    #[ORM\Column(type: 'string', length: 6, nullable: true)]
    public string|null $libraryCardNumber = null;

    public function __construct(string $serialNumber, string $title, string $author)
    {
        $this->serialNumber = $serialNumber;
        $this->title = $title;
        $this->author = $author;
    }
}