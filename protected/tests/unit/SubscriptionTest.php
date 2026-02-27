<?php

use PHPUnit\Framework\TestCase;

class SubscriptionTest extends TestCase
{
    public function testValidationRequiresAuthorAndPhone() {
        $s = new Subscription();
        $this->assertFalse($s->validate());
        $this->assertArrayHasKey('author_id', $s->getErrors());
        $this->assertArrayHasKey('phone', $s->getErrors());
    }

    public function testBelongsToAuthorRelation()
    {
        $author = Author::model()->findByAttributes(array('name' => 'Ivan Ivanov'));
        if ($author === null) {
            $this->markTestSkipped('Seed author not found');
        }

        $sub = new Subscription();
        $sub->author_id = $author->id;
        $sub->phone = '79990009999';
        $this->assertTrue($sub->save(), 'Failed to save subscription');

        $reloaded = Subscription::model()->findByPk($sub->id);
        $this->assertNotNull($reloaded->author);
        $this->assertInstanceOf(Author::class, $reloaded->author);

        $this->assertTrue((bool)Subscription::model()->deleteByPk($sub->id));
    }
}

