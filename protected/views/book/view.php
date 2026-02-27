<h1><?php echo CHtml::encode($model->title); ?></h1>

<p><strong>Year:</strong> <?php echo (int)$model->year; ?></p>
<p><strong>Description:</strong> <?php echo nl2br(CHtml::encode($model->description)); ?></p>
<p><strong>ISBN:</strong> <?php echo CHtml::encode($model->isbn); ?></p>

<p><strong>Authors:</strong>
    <?php echo implode(', ', array_map(function ($a) {
        return CHtml::link(CHtml::encode($a->name), array('author/view', 'id' => $a->id));
    }, $model->authors)); ?>
</p>

<?php if ($model->cover_image): ?>
    <p>
        <img src="<?php echo Yii::app()->request->baseUrl . '/uploads/' . CHtml::encode($model->cover_image); ?>" alt="">
    </p>
<?php endif; ?>

<?php if (!Yii::app()->user->isGuest): ?>
    <p>
        <?php echo CHtml::link('Edit', array('update', 'id' => $model->id)); ?> |
        <?php echo CHtml::link('Delete', array('delete', 'id' => $model->id), array(
            'submit' => array('delete', 'id' => $model->id),
            'confirm' => 'Delete this book?',
        )); ?>
    </p>
<?php endif; ?>

