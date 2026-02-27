<?php

use PHPUnit\Framework\TestCase;

class SmsSenderTest extends TestCase
{
    public function testSendReturnsTrue()
    {
        /** @var SmsSender $sms */
        $sms = Yii::app()->sms;
        $this->assertInstanceOf(SmsSender::class, $sms);

        $result = $sms->send('79990000000', 'Test message');
        $this->assertTrue($result);
    }
}

