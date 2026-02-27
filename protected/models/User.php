<?php

class User extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return array(
            array('username, password_hash', 'required'),
            array('username, password_hash, role, phone', 'length', 'max' => 255),
            array('username', 'unique'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'username' => 'Username',
            'password_hash' => 'Password hash',
            'role' => 'Role',
            'phone' => 'Phone',
            'created_at' => 'Created at',
            'updated_at' => 'Updated at',
        );
    }

    public function beforeSave()
    {
        $now = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;

        return parent::beforeSave();
    }
}

