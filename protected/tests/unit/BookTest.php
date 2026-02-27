<?php

use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    public function testValidationRequiresTitleAndYear()
    {
        $book = new Book();
        $this->assertFalse($book->validate());
        $this->assertArrayHasKey('title', $book->getErrors());
        $this->assertArrayHasKey('year', $book->getErrors());
    }

    public function testRelationsWithAuthorsFromSeed()
    {
        $book = Book::model()->findByAttributes(array('title' => 'PHP and MySQL Basics'));
        if ($book === null) {
            $this->markTestSkipped('Seed book not found');
        }
        $this->assertCount(2, $book->authors, 'Book should have two authors');
    }

    public function testCreateBookWithAuthors()
    {
        $author = Author::model()->findByAttributes(array('name' => 'Ivan Ivanov'));
        if ($author === null) {
            $this->markTestSkipped('Seed author not found');
        }

        $book = new Book();
        $book->title = 'Test book';
        $book->year = 2026;
        $book->authorIds = array($author->id);

        $this->assertTrue($book->save(), 'Failed to save book');

        // MANY_MANY relation is handled via BookController::saveAuthors in real code,
        // but here we just verify that the model can be saved and then deleted.
        $id = $book->id;
        $this->assertNotEmpty($id);

        $this->assertTrue((bool)Book::model()->deleteByPk($id));
    }
}

