<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Post $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Posts'), 'url' => ['/blog']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="post-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <div class='post__view-date mb-2'>
      <?= yii::t('app','Created at ')?>  :  <?= yii::$app->formatter->asDate($model->created_at) ?>
    </div>
    <div class='post__view-body'>
        <?=  yii::$app->formatter->asParagraphs($model->body)?>
    </div>


</div>
