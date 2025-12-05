<?php

namespace MiniLearnpub\Aplication\UseCase\Book\CreateBook\DTO;

use MiniLearnpub\Aplication\UseCase\shared\InteractorDTO;

class BookCreateOutputDTO extends InteractorDTO
{

    function __construct(
        private ?string $id,
        private ?string $title,
        private ?string $description,
        private ?float $price,
        private ?string $bookPath,
        private ?string $mimeType
    ) {
    }

}
