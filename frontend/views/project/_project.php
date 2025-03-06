<?php

/** @var $model \common\models\project */

use yii\helpers\Html;
use yii\helpers\Url;

?>
<a href="<?= Url::to(['project/view', 'id' => $model->id]) ?>" class='project__link'>
    <?php
    $images = $model->imageAbsoulteUrls();

    if (count($images) > 0) { ?>

            <div class="cropped-project-image" style="background-image: url(<?= $images[0] ?>);"></div>
    <?php
    }
    ?>

    <div class="project__name">
        <?= $model->name ?>
    </div>

</a>
