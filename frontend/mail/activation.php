<?php
/**
 * @var \yii\web\View $this
 * @var string $url the absolute activation URL
 */
?>
<?php echo Yii::t('frontend', 'Your activation link: {url}', ['url' => Yii::$app->formatter->asUrl($url)]) ?>
