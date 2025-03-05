<?php

use common\models\Project;
use common\models\Testimonial;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\TestimonialSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var common\models\Project[] $projects */
/** @var boolean isProjectColumnVisible */


?>
<div class="testimonial-index">

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            [
                'attribute' => 'project_id',
                'filter' => $projects,
                 'visible'=> $isProjectColumnVisible,
                'label' => Yii::t('app', 'Project Name'),
                'format' => 'raw',
                'value' => function ($model) {
                    return html::a($model->project->name, ['project/view', 'id' => $model->project_id]);
                }

            ],
            [
                'attribute' => 'customer_image_id',
                'label' => Yii::t('app', 'Customer Image'),
                'format' => 'raw',
                'value' => function ($model) {
                    if (!$model->customerImage) {
                        return null;
                    }
                    return  Html::img($model->customerImage->absoluteUrl(), ['alt' => 'testimonial Images', 'class' => 'testimonial-index__image']);
                }
            ],

            'title',
            'customer_name',
            //'review:ntext',
            'rating',
            [
                'class' => ActionColumn::class,
                // 'urlCreator' => function ($action, Testimonial $model, $key, $index, $column) {
                //     return Url::toRoute(['testimonial/'.$action, 'id' => $model->id]);
                // }
                'controller'=> 'testimonial',
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
