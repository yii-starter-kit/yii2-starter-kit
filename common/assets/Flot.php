<?php

namespace common\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

/**
 * Publishes flot from `node_modules` instead of the `npm-asset/flot` Composer
 * package. Used by the system information page.
 */
class Flot extends AssetBundle
{
    /**
     * @var string
     */
    public $sourcePath = '@base/node_modules/flot/dist/es5';
    /**
     * @var array
     */
    public $js = [
        'jquery.flot.js'
    ];
    /**
     * @var array
     */
    public $depends = [
        JqueryAsset::class
    ];
}
