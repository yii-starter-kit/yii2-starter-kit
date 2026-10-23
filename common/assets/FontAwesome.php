<?php

namespace common\assets;

use yii\web\AssetBundle;

/**
 * Publishes Font Awesome Free from `node_modules`.
 *
 * Replaces `rmrevin\yii\fontawesome\NpmFreeAssetBundle`, which published from
 * the `npm-asset/font-awesome` Composer package. The PHP API used by the views
 * (`FAS::icon()`, `FAR::icon()`) still comes from `rmrevin/yii2-fontawesome`;
 * only the stylesheet and the webfonts move to npm.
 */
class FontAwesome extends AssetBundle
{
    /**
     * @var string|null
     */
    public $sourcePath = '@base/node_modules/@fortawesome/fontawesome-free';

    /**
     * @var array<array<mixed>|string>
     */
    public $css = [
        'css/all.min.css',
    ];
}
