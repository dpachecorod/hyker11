<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerCssFile('@web/css/objetivos/funcionamiento.css');

$this->registerJsFile('@web/plantilla/js/jquery-ui.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/objetivos/funcionamiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Funcionamiento';

$this->params['breadcrumbs'][] = 'Objetivos';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'objetivos/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-hashtag"></i> <span>Objetivos por tipo de empresa</span>
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['objetivos/funcionamiento'], 'enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Micro (nuevos)</label>
					<input type="text" class="form-control" id="micro_n" name="micro_n" value="<?= $objetivos->micro_n ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Pequeña (nuevos)</label>
					<input type="text" class="form-control" id="peque_n" name="peque_n" value="<?= $objetivos->peque_n ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Mediana (nuevos)</label>
					<input type="text" class="form-control" id="media_n" name="media_n" value="<?= $objetivos->media_n ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Micro (trabajados)</label>
					<input type="text" class="form-control" id="micro_t" name="micro_t" value="<?= $objetivos->micro_t ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Pequeña (trabajados)</label>
					<input type="text" class="form-control" id="peque_t" name="peque_t" value="<?= $objetivos->peque_t ?>" />
				</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Mediana (trabajados)</label>
					<input type="text" class="form-control" id="media_t" name="media_t" value="<?= $objetivos->media_t ?>" />
				</div>

				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][133])){ ?>
							<button type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>

<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-sort-amount-asc"></i> <span>Ordenamiento por tipo de empresa</span>
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['objetivos/funcionamiento'], 'enableClientScript' => false]); ?>
			<div class="row">

				<div class="col-md-6 row">
					<div class="col-md-12 text-center mb-3">
						<h6>Sin fines de lucro</h6>
					</div>

					<div id="contenedor_sin" class="col-md-12 row text-center">
						<?php foreach ($opciones_perspectivas_sin as $opcion_perspectiva) { ?>
							<div class="offset-md-2 col-md-8 item_ordenar">
								<i class="fa fa-sort"></i> <span><?= $opcion_perspectiva->obtenerNombre() ?></span>
								<input type="hidden" name="perspectiva_sin[]" value="<?= $opcion_perspectiva->id ?>">
							</div>
						<?php } ?>
					</div>
				</div>

				<div class="col-md-6 row">
					<div class="col-md-12 text-center mb-3">
						<h6>Con fines de lucro</h6>
					</div>

					<div id="contenedor_con" class="col-md-12 row text-center">
						<?php foreach ($opciones_perspectivas_con as $opcion_perspectiva) { ?>
							<div class="offset-md-2 col-md-8 item_ordenar">
								<i class="fa fa-sort"></i> <span><?= $opcion_perspectiva->obtenerNombre() ?></span>
								<input type="hidden" name="perspectiva_con[]" value="<?= $opcion_perspectiva->id ?>">
							</div>
						<?php } ?>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][133])){ ?>
							<button type="submit" class="btn btn-success" name="guardar_2"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
