<?php

namespace App\Api\Library\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Validator\Constraints as Assert;

class CreateBook
{
    #[ApiProperty(example: '123456')]
    #[Assert\NotBlank]
    #[Assert\Length(exactly: 6)]
    public string $serialNumber = '';

    #[ApiProperty(example: 'Clean Code')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    public string $title = '';

    #[ApiProperty(example: 'Robert C. Martin')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    public string $author = '';
}
