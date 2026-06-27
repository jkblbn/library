<?php

namespace App\Api\Library\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Api\Library\Dto\Book as BookDto;
use App\Api\Library\Factory\BookFactory;
use App\Domain\Library\BookFacade;
use App\Domain\Library\Exception\BookNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class BookItemProvider implements ProviderInterface
{
    public function __construct(
        private readonly BookFacade $bookFacade,
        private readonly BookFactory $bookFactory,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $serialNumber = $uriVariables['serialNumber'];
        $violations = $this->validator->validatePropertyValue(BookDto::class, 'serialNumber', $serialNumber);

        if (count($violations) > 0) {
            throw new ValidationException($violations);
        }

        try {
            return $this->bookFactory->createHttpObjectFromDomain(
                $this->bookFacade->getBook($serialNumber),
            );
        } catch (BookNotFoundException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e);
        }
    }
}
