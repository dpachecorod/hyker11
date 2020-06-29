<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/canvas-futuro/editar_area.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar área';

$this->params['breadcrumbs'][] = 'Canvas futuro';
$this->params['breadcrumbs'][] = 'Áreas';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/index';
$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/areas';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $area->nombre ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Pregunta principal</label>
					<textarea class="form-control" name="pregunta_fija" rows="3"><?= $area->pregunta_fija ?></textarea>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Explicación</label>
					<textarea class="form-control" name="explicacion" rows="3"><?= $area->explicacion ?></textarea>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Explicación de elección</label>
					<textarea class="form-control" name="explicacion_eleccion" rows="3"><?= $area->explicacion_eleccion ?></textarea>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>