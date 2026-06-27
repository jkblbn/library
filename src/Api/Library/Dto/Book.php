<?php

namespace App\Api\Library\Dto;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\Response as OpenApiResponse;
use App\Api\Library\Processor\BorrowBookProcessor;
use App\Api\Library\Processor\CreateBookProcessor;
use App\Api\Library\Processor\DeleteBookProcessor;
use App\Api\Library\Processor\ReturnBookProcessor;
use App\Api\Library\Provider\BookCollectionProvider;
use App\Api\Library\Provider\BookItemProvider;
use DateTimeImmutable;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Book',
    operations: [
        new GetCollection(provider: BookCollectionProvider::class),
        new Get(
            uriTemplate: '/books/{serialNumber}',
            uriVariables: ['serialNumber' => new Link(fromClass: Book::class, identifiers: ['serialNumber'])],
            provider: BookItemProvider::class,
        ),
        new Post(
            input: CreateBook::class,
            processor: CreateBookProcessor::class,
            openapi: new OpenApiOperation(
                responses: [
                    '409' => new OpenApiResponse(description: 'Book with given serial number already exists'),
                ]
            ),
        ),
        new Post(
            uriTemplate: '/books/{serialNumber}/borrow',
            status: 204,
            input: BorrowBook::class,
            output: false,
            processor: BorrowBookProcessor::class,
            openapi: new OpenApiOperation(
                responses: [
                    '204' => new OpenApiResponse(description: 'Book borrowed successfully'),
                ]
            ),
        ),
        new Post(
            uriTemplate: '/books/{serialNumber}/return',
            status: 204,
            input: false,
            output: false,
            processor: ReturnBookProcessor::class,
            openapi: new OpenApiOperation(
                responses: [
                    '204' => new OpenApiResponse(description: 'Book returned successfully'),
                ]
            ),
        ),
        new Delete(
            uriTemplate: '/books/{serialNumber}',
            uriVariables: ['serialNumber' => new Link(fromClass: Book::class, identifiers: ['serialNumber'])],
            provider: BookItemProvider::class,
            processor: DeleteBookProcessor::class,
        ),
    ],
)]
class Book
{
    #[ApiProperty(identifier: true, example: '123456')]
    #[Assert\NotBlank]
    #[Assert\Length(exactly: 6)]
    public string $serialNumber = '';

    #[ApiProperty(example: 'Clean Code')]
    public string $title = '';

    #[ApiProperty(example: 'Robert C. Martin')]
    public string $author = '';

    #[ApiProperty(example: false)]
    public bool $isBorrowed = false;

    #[ApiProperty(example: null)]
    public DateTimeImmutable|null $borrowedAt = null;

    #[ApiProperty(example: null)]
    public string|null $libraryCardNumber = null;

    public function __construct(
        string $serialNumber,
        string $title,
        string $author,
        bool $isBorrowed = false,
        DateTimeImmutable|null $borrowedAt = null,
        string|null $libraryCardNumber = null,
    ) {
        $this->serialNumber = $serialNumber;
        $this->title = $title;
        $this->author = $author;
        $this->isBorrowed = $isBorrowed;
        $this->borrowedAt = $borrowedAt;
        $this->libraryCardNumber = $libraryCardNumber;
    }
}
