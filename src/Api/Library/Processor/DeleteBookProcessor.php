<?php

namespace App\Api\Library\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Library\Dto\Book;
use App\Domain\Library\BookFacade;
use App\Domain\Library\Exception\BookCannotBeDeletedException;
use App\Domain\Library\Exception\BookNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class DeleteBookProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly BookFacade $bookFacade,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): null
    {
        /** @var Book $data */
        try {
            $this->bookFacade->deleteBook($data->serialNumber);
        } catch (BookNotFoundException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e);
        } catch (BookCannotBeDeletedException $e) {
            throw new UnprocessableEntityHttpException($e->getMessage(), $e);
        }

        return null;
    }
}
