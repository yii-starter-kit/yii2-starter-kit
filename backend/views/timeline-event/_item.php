<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 * @var common\models\TimelineEvent $model
 */

use yii\helpers\Html;
?>
<div class="timeline-item">
    <span class="time">
        <i class="fa fa-clock-o"></i>
        <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
    </span>
    <h3 class="timeline-header">
        <?php echo Yii::t('backend', 'You have new event') ?>
    </h3>

    <div class="timeline-body">
        <dl>
            <dt><?php echo Yii::t('backend', 'Application') ?>:</dt>
            <dd><?php echo Html::encode($model->application) ?></dd>

            <dt><?php echo Yii::t('backend', 'Category') ?>:</dt>
            <dd><?php echo Html::encode($model->category) ?></dd>

            <dt><?php echo Yii::t('backend', 'Event') ?>:</dt>
            <dd><?php echo Html::encode($model->event) ?></dd>

            <dt><?php echo Yii::t('backend', 'Date') ?>:</dt>
            <dd><?php echo Yii::$app->formatter->asDatetime($model->created_at) ?></dd>
        </dl>
    </div>
</div>