<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = yii::$app->name . ' - Protfolio';
?>
<div class="site-index">


    <div class="p-5 mb-4 bg-transparent text-center rounded-3">
        <?= Html::img('@web/images/photo.png', [
            'alt' => Yii::t('app', 'My profile photo'),
            'class' => 'side-index__photo',
        ]) ?>
        <div class="container-fluid py-5 text-center">
            <h1 class="side-index__h1"> <?= yii::t('app','Hello , my name is Shaza !') ?></h1>
             <p class='lead'><?= yii::t('app',"I'am Passionat yii2 developement web applications ") ?></p>
            <p>
                <?= html::a(yii::t('app','See My Work'),['/project'],['class'=> 'btn btn-lg btn-success'])?>
            </p>
        </div>
    </div>

    <div class="body-content">
    </div>
</div>
