<?php

namespace App\Api\Library\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Api\Library\Dto\Book;
use App\Api\Library\Dto\CreateBook;
use App\Api\Library\Factory\BookFactory;
use App\Domain\Library\BookFacade;
use App\Domain\Library\Exception\BookAlreadyExistsException;
use App\Domain\Library\Exception\BookValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
class CreateBookProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly BookFacade $bookFacade,
        private readonly BookFactory $bookFactory,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Book
    {
        /** @var CreateBook $data */
        $book = $this->bookFactory->createDomainObjectFromHttpCreate($data);

        try {
            $savedBook = $this->bookFacade->createBook($book);
        } catch (BookValidationException $e) {
            throw new ValidationException(new ConstraintViolationList([new ConstraintViolation($e->getMessage(), null, [], null, null, null)]));
        } catch (BookAlreadyExistsException $e) {
            throw new ConflictHttpException($e->getMessage(), $e);
        }

        return $this->bookFactory->createHttpObjectFromDomain($savedBook);
    }
}
