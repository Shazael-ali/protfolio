  <?php

    use kartik\rating\StarRating;
    use yii\helpers\Html;

    /**
     * @var \common\models\Testimonial $model
     */

    ?>

  <div class='testimonial_container'>
      <?php if ($model->customerImage): ?>
          <?= Html::img($model->customerImage->absoluteUrl(), ['alt' => 'customer image']) ?>
      <?php endif; ?>
      <span class='customer-name'>
          <?= $model->customer_name ?>
      </span>



      <div class='my-3'>
          <?= StarRating::widget([
                'name' => 'rating',
                'value' => $model->rating,
                'pluginOptions' => [
                    'displayOnly' => true,
                    'size' => 'sm'
                ]
            ]) ?>
      </div>

      <div class='my-3 fw-bold'>
          <h6>
              <?= $model->title ?>
          </h6>
      </div>

      <div class='my-3'>
          <?= $model->review ?>
      </div>

  </div>
