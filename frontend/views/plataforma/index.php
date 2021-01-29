<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/plataforma/index.js', ['position' => \yii\web\View::POS_END]);

$this->title = 'Inicio';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = '';
$this->params['icon_breadcrumbs'][] = 'icon-stack';

$usuario = \Yii::$app->user->getIdentity();

$session = Yii::$app->session;

$suscIsValid = $usuario->suscripcionValida();
?>


<!-- Cover area -->
<div class="profile-cover">
	<div class="profile-cover-img" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url(<?= Url::to('@web/images/slider_2/1.jpg') ?>)"></div>
	<div class="media_top"></div>
	<div class="media">
		<div class="media-left"></div>

		<div class="media-body"></div>

		<div class="media-right media-middle"></div>
	</div>
</div>
<!-- /cover area -->

<div class="row">
	<div class="col-md-12 text-center">
		<?= $seccion->titulo ?>
	</div>
</div>

<div class="row mt-4">
	<div class="col-md-12">
		<?= $seccion->instrucciones ?>
	</div>
</div>

<div class="row mt-4">
	<div class="col-md-12 text-center">
	<?php if($suscIsValid){ ?>
		<a href="<?= Url::to(['diagnostico/instrucciones'])?>" class="btn btn-warning waves-effect waves-light m-1">Ir a Diagnóstico Empresarial</a>
	<?php } ?>
	</div>
</div>