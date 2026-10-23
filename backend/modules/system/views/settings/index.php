<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 */

use common\components\keyStorage\FormWidget;
use rmrevin\yii\fontawesome\FAS;

/**
 * @var \yii\web\View $this
 * @var \common\components\keyStorage\FormModel $model
 */

$this->title = Yii::t('backend', 'Application settings');

?>

<?php echo FormWidget::widget([
    'model' => $model,
    'formClass' => \yii\bootstrap5\ActiveForm::class,
    'submitText' => FAS::icon('save').' '.Yii::t('backend', 'Save'),
    'submitOptions' => ['class' => 'btn btn-primary'],
]) ?>
