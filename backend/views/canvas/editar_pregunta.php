<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla/plugins/switchery/css/switchery.min.css');

$this->registerJsFile('@web/plantilla/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/canvas/editar_pregunta.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar pregunta';

$this->params['breadcrumbs'][] = 'Canvas';
$this->params['breadcrumbs'][] = $area->nombre;
$this->params['breadcrumbs'][] = 'Preguntas';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'canvas/index';
$this->params['ruta_breadcrumbs'][] = 'canvas/areas';
$this->params['ruta_breadcrumbs'][] = 'canvas/preguntas-area?id='.$area->id;
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Pregunta</label>
					<textarea class="form-control" name="pregunta" rows="2"><?= $pregunta->pregunta ?></textarea>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<input type="hidden" name="id_seccion" value="<?= $area->id ?>">
					<button type="submit" data-accion="guardar-instrucciones" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>
