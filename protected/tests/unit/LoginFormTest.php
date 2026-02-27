<?php

use PHPUnit\Framework\TestCase;

class LoginFormTest extends TestCase
{
    public function testAdminLoginSuccess()
    {
        $model = new LoginForm();
        $model->username = 'admin';
        $model->password = 'admin';

        $this->assertTrue($model->validate(), 'Admin credentials should validate');
        $this->assertTrue($model->login(), 'Admin should be able to login');
        $this->assertFalse(Yii::app()->user->isGuest);
        $this->assertEquals('admin', Yii::app()->user->name);
    }

    public function testLoginFailsWithWrongPassword()
    {
        Yii::app()->user->logout();

        $model = new LoginForm();
        $model->username = 'admin';
        $model->password = 'wrong';

        $this->assertFalse($model->login());
    }
}

