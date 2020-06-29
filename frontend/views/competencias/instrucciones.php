<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/competencias/instrucciones.js', ['position' => \yii\web\View::POS_END]);

$this->title = 'Instrucciones';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = '';
$this->params['icon_breadcrumbs'][] = 'icon-stack';

?>

<!-- Cover area -->
<div class="profile-cover">
	<div class="profile-cover-img" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url(<?= Url::to('@web/images/slider_2/1.jpg') ?>)"></div>
	<div class="media_top"></div>
	<div class="media">
		<div class="media-left"></div>

		<div class="media-body"></div>

		<div class="media-right media-middle">
			<h2 class="color_blanco">
          		Competencias centrales
      		</h2>
		</div>
	</div>
</div>
<!-- /cover area -->

<div class="row">
	<div class="col-md-12 text-center">
		<?= $seccion->titulo ?>
	</div>
</div>

<div class="row mt_30">
	<div class="col-md-4 text-center">
		<img src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width: 250px; margin-top: 50px;">
	</div>
	<div class="col-md-8">
		<?= $seccion->instrucciones ?>
	</div>
</div>

<div class="row mt_30">
	<div class="col-md-12 text-right">
		<a class="btn btn-warning waves-effect waves-light m-1" <?= $tipo_usuario == 1 ? 'href = "/competencias/clientes"' : 'href = "/competencias/resumen"' ?>>Iniciar</a>
	</div>
</div>
