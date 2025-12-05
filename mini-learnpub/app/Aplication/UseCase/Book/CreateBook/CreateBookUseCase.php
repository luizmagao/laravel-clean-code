<?php

namespace MiniLearnpub\Aplication\UseCase\Book\CreateBook;

class CreateBookUseCase
{

    function __construct(
        private BookCreateInputDTO $input,
        private BookRepositoryInterface $repository
    ) {
    }

    public function handle(): BookCreateOutputDTO
    {
        $data = $this->input->getData();
        $entity = new Book(
            id: $data['id'],
            title: $data['title'],
            description: $data['description'],
            price: $data['price'],
            bookPath: $data['book_path'],
            mimeType: $data['mime_type']
        );

        $this->validate($entity);
        $createdBook = $this->repository->create($data);

        return new BookCreateOutputDTO(
            $createdBook->id,
            $createdBook->title,
            $createdBook->description,
            $createdBook->price,
            $createdBook->book_path
        );
    }

}
