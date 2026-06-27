<?php

namespace App\Api\Library\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Api\Library\Dto\Book as BookDto;
use App\Domain\Library\BookFacade;
use App\Domain\Library\Exception\BookNotBorrowedException;
use App\Domain\Library\Exception\BookNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ReturnBookProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly BookFacade $bookFacade,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): null
    {
        $serialNumber = $uriVariables['serialNumber'];

        $violations = $this->validator->validatePropertyValue(BookDto::class, 'serialNumber', $serialNumber);
        
        if (count($violations) > 0) {
            throw new ValidationException($violations);
        }

        try {
            $this->bookFacade->returnBook($serialNumber);
        } catch (BookNotFoundException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e);
        } catch (BookNotBorrowedException $e) {
            throw new UnprocessableEntityHttpException($e->getMessage(), $e);
        }

        return null;
    }
}