<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Url;
use yii\helpers\Html;

use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\bootstrap\ActiveForm;

use yii\widgets\Breadcrumbs;

use frontend\assets\ServicioAsset;
use common\widgets\Alert;

use common\models\ClientesLoginForm;
use common\models\SlidesInicio;
use common\models\WebHiker;

ServicioAsset::register($this);

$model = new ClientesLoginForm();
$imagenes_logo = new SlidesInicio();
$web_hiker_1 = WebHiker::findOne('1');
$web_hiker_2 = WebHiker::findOne('2');
$web_hiker_3 = WebHiker::findOne('3');
$web_hiker_4 = WebHiker::findOne('4');
$web_hiker_5 = WebHiker::findOne('5');
$web_hiker_6 = WebHiker::findOne('6');
$web_hiker_7 = WebHiker::findOne('7');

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
<body>
<?php $this->beginBody() ?>

    <!--  Pre-Loader Start -->
    <div id="preloader">
        <div class="pre_img">
            <img src="<?= Url::to('@web/plantilla/images/pre-loader.gif') ?>" alt="">
        </div>
    </div>
    <!--  Pre-Loader End -->

    <!--  Header Part Start  -->
    <header id="header_part">
        <nav class="navbar navbar-default my_nav nav_scrl_2">
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="row">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#nav_list" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="main_logo" href="<?= Url::to(['site/index']) ?>">
                            <img id="logo_headbar" src="<?= file_exists($imagenes_logo->getPathLogo('claro')) ? $imagenes_logo->getUrlLogo('claro').'?t='.time() : 'https://via.placeholder.com/110x110' ?>" alt="LOGO">
                        </a>
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="nav_list">
                        <ul class="nav navbar-nav navbar-right">
                            <li><a href="<?= Url::to(['site/index']) ?>#header_part"><?= $web_hiker_1->nombre ?></a></li>
                            <li><a href="<?= Url::to(['site/index']) ?>#about_part"><?= $web_hiker_2->nombre ?></a></li>
                            <li><a href="<?= Url::to(['site/index']) ?>#service_part"><?= $web_hiker_3->nombre ?></a></li>
                            <li><a href="<?= Url::to(['site/index']) ?>#sistemas_part"><?= $web_hiker_4->nombre ?></a></li>
                            <li class="active"><a href="<?= Url::to(['site/index']) ?>#blog_part"><?= $web_hiker_5->nombre ?></a></li>
                            <li><a href="<?= Url::to(['site/index']) ?>#contact_part"><?= $web_hiker_6->nombre ?></a></li>
                            <li><a href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal"><?= $web_hiker_7->nombre ?></a></li>
                        </ul>
                    </div>
                    <!-- /.navbar-collapse -->
                </div>
            </div>
            <!-- /.container -->
        </nav>
    </header>
    <!--  Header Part End  -->

    <?= $content ?>

    <!--  footer Part Start  -->
    <footer id="footer_part">
        <div id="footet_bottom">
            <div class="container">
                <div class="row">
                    <div class="footer_main">
                        <div class="col-sm-5">
                            <div class="footer_left">
                                <ul>
                                    <li>Copyright © <?= date('Y') ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="footer_right text-right">
                                <ul>
                                    <li>Desarrollado por <a href="http://solgeek.com" target="_blank">Solgeek</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--  Footer Part End  -->

    <!--  Bact to Top button start -->
    <div id="backtotop">
        <i class="fa fa-arrow-up backtotop_btn"></i>
    </div>
    <!--  Bact to Top button End -->

    <!-- Modal -->
    <div class="modal fade z_index_10000" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="overflow-y: hidden;">
        <div class="modal-dialog" role="document">
            <div class="modal-content widg_4">
                <?php $form = ActiveForm::begin(['action' => ['site/login'], 'id' => 'login-form', 'enableClientScript' => false]); ?>
                    <div class="modal-header">
                        <h3 class="modal-title" id="exampleModalLabel">Iniciar sesión</h3>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'username')->textInput(['autofocus' => true])->label('Usuario') ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'password')->passwordInput()->label('Contraseña') ?>
                            </div>
                            <div class="col-md-12 hidden">
                                <?= $form->field($model, 'rememberMe')->checkbox() ?>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="button" data-dismiss="modal">Cancelar</button>
                            </div>
                            <div class="col-md-6">
                                <?= Html::submitButton('Ingresar', ['name' => 'login-button']) ?>
                            </div>
                        </div>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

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
