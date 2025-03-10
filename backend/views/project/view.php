<?php

use common\models\Project;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Project $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="project-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (yii::$app->user->can('manageProjects')) : ?>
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
    <?php endif; ?>

    <p>
        <?= Html::a(Yii::t('app', 'New Testimonial'), ['testimonial/create', 'project_id' => $model->id], ['class' => 'btn btn-dark']) ?>
    </p>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            [
                'label' => Yii::t('app', 'Images'),
                'format' => 'raw',
                'value' => function ($model) {
                    /**
                     * @var $model \common\models\Projects
                     */
                    if (!$model->hasImages()) {
                        return null;
                    }
                    $imageHtml = '';
                    foreach ($model->projectImages as $image) {
                        $imageHtml .= Html::img($image->file->absoluteUrl(), ['alt' => 'project Images', 'width' => '150', 'height' => '150', 'class' => 'project-view__image']);
                    }
                    return $imageHtml;
                }
            ],
            'tech_stack:raw',
            'description:raw',
            'start_date',
            'end_date',

        ],
    ]) ?>

    <div class='my-5'>
        <h1>Testimonials</h1>
    </div>

    <?= $this->render('/testimonial/_gridView', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'projects' => $projects,
        'isProjectColumnVisible' => false


    ]) ?>


</div>
