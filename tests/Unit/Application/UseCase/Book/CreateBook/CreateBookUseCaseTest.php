<?php

namespace Tests\Unit\Application\UseCase\Book\CreateBook;

use PHPUnit\Framework\TestCase;
use MiniLearnpub\Application\UseCase\Book\CreateBook\CreateBookUseCase;

class CreateBookUseCaseTest extends TestCase
{

    public function testShouldCreateANewBookViaUseCase()
    {
        $repository = $this->getRepositoryMock();

        $input = BookCreateInputDTO::create(
            '9f0d3fbb-4ec3-4af7-ab40-97fc0f607d1e', // ID will be generated inside the use case
            'My Awesome Book',                      // Title
            'My description book',                  // Description
            25.50,                                  // Price
            'path_book',                            // Book Path
            'text/markdown'                         // Mime Type
        );

        $useCase = new CreateBookUseCase($input, $repository);
        $useCase->handle();

        $this->$this->assertInstanceOf(BookCreateOutputDTO::class, $result);

        $data = $result->getData();

        $this->assertEquals('9f0d3fbb-4ec3-4af7-ab40-97fc0f607d1e', $data['id']);
        $this->assertEquals('My Awesome Book', $data['title']);
    }

    private function getRepositoryMock()
    {
        $return = new \stdClass();
        $return->id = '9f0d3fbb-4ec3-4af7-ab40-97fc0f607d1e';
        $return->title = 'My Awesome Book';
        $return->description = 'My description book';
        $return->price = 25.50;
        $return->book_path = 'path_book';

        $model = $this->createMock(Book::class);

        $mock = $this->getMockBuilder(BookEloquentRepository::class)
            ->onlyMethods(['create'])
            ->setConstructorArgs([$model])
            ->getMock();

        $mock->expects($this->once())
            ->method('create')
            ->willReturn($return);

        return $mock;
    }

}
