<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/valores/funcionamiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Funcionamiento';

$this->params['breadcrumbs'][] = 'Valores';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'valores/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-building"></i> <span>Cantidad máxima de valores</span>
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['valores/guardar-parametros'], 'enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Micro empresa</label>
					<input type="text" class="form-control" id="micro_valores" name="micro_valores" value="<?= $parametros_valores->micro_valores ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Pequeña empresa</label>
					<input type="text" class="form-control" id="peque_valores" name="peque_valores" value="<?= $parametros_valores->peque_valores ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Mediana empresa</label>
					<input type="text" class="form-control" id="media_valores" name="media_valores" value="<?= $parametros_valores->media_valores ?>" />
				</div>

				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][81])){ ?>
							<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
