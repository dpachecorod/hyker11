<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/canvas-futuro/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Configuración general';

$this->params['breadcrumbs'][] = 'Canvas futuro';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/index';
$this->params['ruta_breadcrumbs'][] = '';

?>

<div class="card">
	<div class="card-header">
		<div class="card-title">
			Título e instrucciones
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['canvas-futuro/guardar-instrucciones'], 'enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<textarea id="titulo" name="titulo"><?= $seccion_hiker->titulo ?></textarea>
				</div>

				<div class="form-group col-lg-12">
					<textarea id="instrucciones" name="instrucciones"><?= $seccion_hiker->instrucciones ?></textarea>
				</div>

				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][97])){ ?>
						<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
