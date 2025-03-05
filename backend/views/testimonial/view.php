<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Testimonial $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Testimonials'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="testimonial-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'project_id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($model){
                    /** @var $model \common\models\testimonial */
                    return html::a($model->project->name , ['project/view', 'id'=>$model->project_id ]);

                }
            ],
            [
                'label'=> Yii::t('app','Image'),
                 'format'=>'raw',
                 'value'=> function($model){
                   if(!$model->customerImage){
                    return null;
                   }
                   return  Html::img($model->customerImage->absoluteUrl(), ['alt' => 'testimonial Images', 'width' => '150', 'height' => '150', 'class' => 'testimonial-view__image']);

                 }
            ]
            ,
            'title',
            'customer_name',
            'review:ntext',
            'rating',
        ],
    ]) ?>

</div>
