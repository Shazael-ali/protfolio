<?php

use kartik\editors\Summernote;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Project $model */
/** @var yii\widgets\ActiveForm $form */

$this->registerJsFile(
    '@web/js/projectForm.js',
    ['depends' => [\yii\web\JqueryAsset::class]]
)
?>


<div class="project-form">

    <?php $form = ActiveForm::begin() ?>
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'tech_stack')->widget(Summernote::class, [
        'useKrajeePresets' => true,
    ]); ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'start_date')->widget(\yii\jui\DatePicker::class, []) ?>
    <?= $form->field($model, 'end_date')->widget(\yii\jui\DatePicker::class, []) ?>
    <div class='d-flex flex-wrap'>
        <?php foreach ($model->projectImages as $image):
        ?>
            <div id='project-form__image-container-<?= $image->id ?>' class='me-3'>
                <?= Html::img($image->file->absoluteUrl(), ['alt' => 'project Image', 'width' => '200', 'height' => '200', 'class' => 'project-view__image']) ?>

                <?= Html::button(Yii::t('app', 'Delete'), ['class' => 'btn btn-danger btn-delete-project', 'data-project-image-id' => $image->id]) ?>

                <div id='project-form__image-error-message-<?= $image->id ?>'></div>
            </div>

        <?php endforeach; ?>
    </div>

    <?= $form->field($model, 'imageFile')->fileInput() ?>

    <?php
    //$form->field($model, 'end_date')->widget(\yii\jui\DatePicker::class, [
    // 'options' => [
    //     'readonly' => true
    // ],
    // ])
    ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
