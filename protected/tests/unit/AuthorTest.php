<?php

use PHPUnit\Framework\TestCase;

class AuthorTest extends TestCase
{
    public function testAuthorUsesAuthorTable()
    {
        $author = new Author();
        $this->assertEquals('author', $author->tableName());
    }

    public function testNewAuthorSavesWithTimestamps()
    {
        $author = new Author();
        $author->name = 'Test Author';

        $this->assertTrue($author->save(), 'Failed to save author');

        $this->assertNotEmpty($author->created_at);
        $this->assertNotEmpty($author->updated_at);

        $id = $author->id;
        $this->assertTrue((bool)Author::model()->deleteByPk($id));
    }
}

