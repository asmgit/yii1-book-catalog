<h1><?php echo CHtml::encode($model->name); ?></h1>

<h3>Author books</h3>
<?php if ($model->books): ?>
    <ul>
        <?php foreach ($model->books as $book): ?>
            <li><?php echo CHtml::link(CHtml::encode($book->title), array('book/view', 'id' => $book->id)); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No books yet.</p>
<?php endif; ?>

<h3>Subscribe to new books</h3>

<?php if (Yii::app()->user->hasFlash('subscription')): ?>
    <p><?php echo CHtml::encode(Yii::app()->user->getFlash('subscription')); ?></p>
<?php endif; ?>

<?php $form = $this->beginWidget('CActiveForm'); ?>

    <?php echo $form->hiddenField($subscription, 'author_id'); ?>

    <div>
        <?php echo $form->label($subscription, 'phone'); ?>
        <?php echo $form->textField($subscription, 'phone'); ?>
        <?php echo $form->error($subscription, 'phone'); ?>
    </div>

    <div>
        <?php echo CHtml::submitButton('Subscribe'); ?>
    </div>

<?php $this->endWidget(); ?>

<?php if (!Yii::app()->user->isGuest): ?>
    <p>
        <?php echo CHtml::link('Edit', array('update', 'id' => $model->id)); ?> |
        <?php echo CHtml::link('Delete', array('delete', 'id' => $model->id), array(
            'submit' => array('delete', 'id' => $model->id),
            'confirm' => 'Delete this author?',
        )); ?>
    </p>
<?php endif; ?>

