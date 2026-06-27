<?php

namespace App\Api\Library\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Api\Library\Factory\BookFactory;
use App\Domain\Library\BookFacade;

class BookCollectionProvider implements ProviderInterface
{
    public function __construct(
        private readonly BookFacade $bookFacade,
        private readonly BookFactory $bookFactory,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $books = $this->bookFacade->getBooks();

        return array_map($this->bookFactory->createHttpObjectFromDomain(...), $books);
    }
}
