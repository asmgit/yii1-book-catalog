<?php $form = $this->beginWidget('CActiveForm', array(
    'htmlOptions' => array('enctype' => 'multipart/form-data'),
)); ?>

    <div>
        <?php echo $form->label($model, 'title'); ?>
        <?php echo $form->textField($model, 'title'); ?>
        <?php echo $form->error($model, 'title'); ?>
    </div>

    <div>
        <?php echo $form->label($model, 'year'); ?>
        <?php echo $form->textField($model, 'year'); ?>
        <?php echo $form->error($model, 'year'); ?>
    </div>

    <div>
        <?php echo $form->label($model, 'description'); ?>
        <?php echo $form->textArea($model, 'description'); ?>
        <?php echo $form->error($model, 'description'); ?>
    </div>

    <div>
        <?php echo $form->label($model, 'isbn'); ?>
        <?php echo $form->textField($model, 'isbn'); ?>
        <?php echo $form->error($model, 'isbn'); ?>
    </div>

    <div>
        <?php echo $form->label($model, 'cover_image'); ?>
        <?php echo $form->fileField($model, 'cover_image'); ?>
        <?php echo $form->error($model, 'cover_image'); ?>
    </div>

    <div>
        <?php echo $form->label($model, 'authorIds'); ?>
        <?php echo CHtml::checkBoxList('Book[authorIds]', $model->authorIds, $authors); ?>
    </div>

    <div>
        <?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
    </div>

<?php $this->endWidget(); ?>

