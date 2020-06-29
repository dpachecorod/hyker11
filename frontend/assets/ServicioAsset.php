<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class ServicioAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plantilla/css/bootstrap.min.css',
        'plantilla/css/animate.min.css',
        'plantilla/css/font-awesome.min.css',
        'plantilla/css/slick.css',
        'plantilla/css/venobox.css',
        'plantilla/css/style.css?t=1591050683',
        'plantilla/plugins/notifications/css/lobibox.min.css',
        'plantilla/css/responsive.css',
    ];
    public $js = [
        'plantilla/js/jquery-1.12.4.min.js',
        'plantilla/js/bootstrap.min.js',
        'plantilla/js/imagesloaded.min.js',
        'plantilla/js/jquery.counterup.min.js',
        'plantilla/js/jquery.filterizr.min.js',
        'plantilla/js/slick.min.js',
        'plantilla/js/venobox.min.js',
        'plantilla/js/waypoints.min.js',
        'plantilla/plugins/notifications/js/lobibox.min.js',
        'plantilla/plugins/notifications/js/notifications.min.js',
        'plantilla/js/script_servicio.js',
    ];
    public $depends = [
        //'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    ];
}
