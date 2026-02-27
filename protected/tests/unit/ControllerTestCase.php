<?php

use PHPUnit\Framework\TestCase;

abstract class ControllerTestCase extends TestCase
{
    protected function loginAs($username, $password)
    {
        $identity = new UserIdentity($username, $password);
        $this->assertTrue($identity->authenticate(), 'Failed to authenticate test user');
        Yii::app()->user->login($identity, 0);
    }

    protected function logout()
    {
        Yii::app()->user->logout();
    }

    /**
     * @return TestHttpRequest
     */
    protected function getRequest()
    {
        return Yii::app()->getRequest();
    }
}

