<?php

/* @var $this \yii\web\View */
/* @var $content string */

use frontend\assets\DashboardAsset;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;

DashboardAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="57x57" href="<?= Url::to('@web/images/favicon/apple-icon-57x57.png') ?>">
    <link rel="apple-touch-icon" sizes="60x60" href="<?= Url::to('@web/images/favicon/apple-icon-60x60.png') ?>">
    <link rel="apple-touch-icon" sizes="72x72" href="<?= Url::to('@web/images/favicon/apple-icon-72x72.png') ?>">
    <link rel="apple-touch-icon" sizes="76x76" href="<?= Url::to('@web/images/favicon/apple-icon-76x76.png') ?>">
    <link rel="apple-touch-icon" sizes="114x114" href="<?= Url::to('@web/images/favicon/apple-icon-114x114.png') ?>">
    <link rel="apple-touch-icon" sizes="120x120" href="<?= Url::to('@web/images/favicon/apple-icon-120x120.png') ?>">
    <link rel="apple-touch-icon" sizes="144x144" href="<?= Url::to('@web/images/favicon/apple-icon-144x144.png') ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?= Url::to('@web/images/favicon/apple-icon-152x152.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= Url::to('@web/images/favicon/apple-icon-180x180.png') ?>">
    <link rel="icon" type="image/png" sizes="192x192"  href="<?= Url::to('@web/images/favicon/android-icon-192x192.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= Url::to('@web/images/favicon/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= Url::to('@web/images/favicon/favicon-96x96.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= Url::to('@web/images/favicon/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= Url::to('@web/images/favicon/manifest.json') ?>">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="<?= Url::to('@web/images/favicon/ms-icon-144x144.png') ?>">
    <meta name="theme-color" content="#ffffff">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<!-- <body class="bg-theme bg-theme1"> -->
<body>
    <?php $this->beginBody() ?>


    <!-- start loader -->
    <!-- <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div> -->
    <!-- end loader -->

    <!-- Start wrapper-->
    <div id="wrapper">

        <?= $this->render('_sidebar') ?>

        <?= $this->render('_header_pr') ?>

        <div class="clearfix"></div>

        <div class="content-wrapper" style="position: relative; z-index: 1000;">
            <div class="container-fluid">

                <!-- Breadcrumb-->
                <div class="row pt-2 pb-2">
                    <div class="col-sm-9">
                        <h4 class="page-title"><?= $this->title ?></h4>
                        <?php if(isset($this->params['breadcrumbs']) && (count($this->params['breadcrumbs']) > 1)) { ?>
                            <ol class="breadcrumb">
                                <?php for ($i = 0; $i < count($this->params['breadcrumbs']) - 1; $i++) { 
                                    echo '<li class="breadcrumb-item"><a href="'.Url::to([$this->params['ruta_breadcrumbs'][$i]]).'">'.$this->params['breadcrumbs'][$i].'</a></li>';
                                } ?>
                                <li class="breadcrumb-item active"><?= $this->params['breadcrumbs'][count($this->params['breadcrumbs']) - 1] ?></li>
                            </ol>
                        <?php } ?>
                    </div>
                    <div class="col-sm-3">
                        <?php if(isset($this->params['breadcrumbs']) &&(count($this->params['opciones']) > 0)){ ?>
                            <?php if(count($this->params['opciones']) > 1){ ?>
                                <div class="btn-group float-sm-right">
                                    <a<?= $this->params['id_opciones'][0] != '' ? ' id="'.$this->params['id_opciones'][0].'"' : '' ?> href="<?= $this->params['ruta_opciones'][0] != 'javascript:void(0)' ? Url::to([$this->params['ruta_opciones'][0]]) : $this->params['ruta_opciones'][0] ?>" class="btn btn-success waves-effect waves-light"><i class="<?= $this->params['icono_opciones'][0] ?> mr-1"></i> <?= $this->params['opciones'][0] ?></a>
                                    <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split waves-effect waves-light" data-toggle="dropdown">
                                        <span class="caret"></span>
                                    </button>
                                    <div class="dropdown-menu">
                                        <?php for ($i = 1; $i <= count($this->params['opciones']) - 1; $i++) {
                                            $id_id = '';
                                            if($this->params['id_opciones'][$i] != '')
                                                $id_id = ' id="'.$this->params['id_opciones'][$i].'"';

                                            $ruta_ruta = $this->params['ruta_opciones'][$i];
                                            if($this->params['ruta_opciones'][$i] != 'javascript:void(0)')
                                                $ruta_ruta = Url::to([$this->params['ruta_opciones'][$i]]);

                                            echo '<a'.$id_id.' href="'.$ruta_ruta.'" class="dropdowna-item">'.$this->params['opciones'][$i].'</a>';
                                        } ?>
                                    </div>
                                </div>
                            <?php }else{ ?>
                                <div class="btn-group float-sm-right">
                                    <a<?= $this->params['id_opciones'][0] != '' ? ' id="'.$this->params['id_opciones'][0].'"' : '' ?> href="<?= $this->params['ruta_opciones'][0] != 'javascript:void(0)' ? Url::to([$this->params['ruta_opciones'][0]]) : $this->params['ruta_opciones'][0] ?>" class="btn btn-success waves-effect waves-light"><i class="<?= $this->params['icono_opciones'][0] ?> mr-1"></i> <?= $this->params['opciones'][0] ?></a>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <!-- End Breadcrumb-->

                <?= $content ?>

            </div>
            <!-- End container-fluid-->

        </div>
        <!--End content-wrapper-->
        <!--Start Back To Top Button-->
        <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
        <!--End Back To Top Button-->
        
    </div>
    <!--End wrapper-->

    <?php $this->endBody() ?>
    <script>
        <?php if(Yii::$app->session->hasFlash('success')){ ?>
            $(document).ready(function() {
                Lobibox.notify('success', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    delayIndicator: false,
                    icon: 'fa fa-check-circle',
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: '<?= Yii::$app->session->getFlash("success") ?>'
                });
            });
        <?php } ?>

        <?php if(Yii::$app->session->hasFlash('error')){ ?>
            $(document).ready(function() {
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    delayIndicator: false,
                    icon: 'fa fa-exclamation-circle',
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: '<?= Yii::$app->session->getFlash("error") ?>'
                });
            });
        <?php } ?>
    </script>
</body>
</html>
<?php $this->endPage() ?>
