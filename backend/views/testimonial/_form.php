<?php

use kartik\file\FileInput;
use kartik\rating\StarRating;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Testimonial $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $projects  */
?>

<div class="testimonial-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'project_id')->dropDownList($projects, ['prompt' => Yii::t('app', 'Select a project')]) ?>
    <?= $form->field($model, 'imageFile')->widget(FileInput::class, [

        'options' => ['accept' => 'image/*'],
        'pluginOptions' => [
            'initialPreview' => $model->imageAbsoulteUrl(),
            'initialPreviewAsData' => true,
            'initialPreviewConfig' => $model->imageConfig(),
            'showUpload' => false,
            'deleteUrl' => Url::to(['testimonial/delete-customer-image'])
        ],

    ]) ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'customer_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'review')->textarea(['rows' => 6]) ?>

    <?php //$form->field($model, 'rating')->textInput() ?>
    <?= $form->field($model, 'rating')->widget(StarRating::class, [
     'pluginOptions' => [
        'step' => 1,
        'min'=>0,
        'max'=>5,
            'starCaptions' => [
                0 => 'Extremely Poor',
                2 => 'Very Poor',
                4 => 'Poor',
                6 => 'Ok',
                8 => 'Good',
                10 => 'Very Good',
                12 => 'Extremely Good',
            ],
            'starCaptionClasses' => [
                0 => 'text-danger',
                2 => 'text-danger',
                4 => 'text-warning',
                6 => 'text-info',
                8 => 'text-primary',
                10 => 'text-success',
                12 => 'text-success'
            ],
     ],

    ]);?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
