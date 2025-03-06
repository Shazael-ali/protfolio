<?php

use kartik\rating\StarRating;
use yii\bootstrap5\Carousel;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var common\models\Project $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="project-view">

    <h1 class='text-capitalize'><?= Html::encode($this->title) ?></h1>


    <div class="project_view__dates">
        <?= $model->start_date . ' ' . yii::t('app', 'to') . ' ' . $model->end_date ?>
    </div>

    <?= Carousel::widget([
        'items' => $model->carouselImages(),

    ]); ?>

    <div class='project_view__tech-stack my-1'>
        <span class="fw-bold"><?= yii::t('app', 'Tech stack') ?> :</span>
        <?= $model->tech_stack ?>
    </div>

    <div class='project_view_description '>
        <?= $model->description ?>

    </div>


        <h2 class='my-5'><?= yii::t('app', 'Testimonials') ?>:</h2>
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'testimonial'],
            'itemView' => '_testimonial',
            'layout' => "{items}\n{pager}"
        ])
        ?>
</div>
