<?php

class AuthorController extends CController
{
    public function filters()
    {
        return array(
            'accessControl',
        );
    }

    public function accessRules()
    {
        return array(
            array('allow',
                'actions' => array('index', 'view'),
                'users' => array('*'),
            ),
            array('allow',
                'actions' => array('create', 'update', 'delete'),
                'users' => array('@'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionIndex()
    {
        $dataProvider = new CActiveDataProvider('Author', array(
            'pagination' => array('pageSize' => 20),
            'sort' => array('defaultOrder' => 't.name ASC'),
        ));
        $this->render('index', array('dataProvider' => $dataProvider));
    }

    public function actionView($id)
    {
        $model = $this->loadModel($id);
        $subscription = new Subscription();
        $subscription->author_id = $model->id;

        if (isset($_POST['Subscription'])) {
            $subscription->attributes = $_POST['Subscription'];
            $subscription->author_id = $model->id;
            if ($subscription->save()) {
                Yii::app()->user->setFlash('subscription', 'You have subscribed to this author.');
                $this->refresh();
            }
        }

        $this->render('view', array(
            'model' => $model,
            'subscription' => $subscription,
        ));
    }

    public function actionCreate()
    {
        $model = new Author();

        if (isset($_POST['Author'])) {
            $model->attributes = $_POST['Author'];
            if ($model->save()) {
                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('create', array('model' => $model));
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['Author'])) {
            $model->attributes = $_POST['Author'];
            if ($model->save()) {
                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('update', array('model' => $model));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $this->loadModel($id)->delete();
            if (!isset($_GET['ajax'])) {
                $this->redirect(array('index'));
            }
        } else {
            throw new CHttpException(400, 'Bad request.');
        }
    }

    protected function loadModel($id)
    {
        $model = Author::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Author not found.');
        }
        return $model;
    }
}

