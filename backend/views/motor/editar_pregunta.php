<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/motor/editar_pregunta.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar pregunta';

$this->params['breadcrumbs'][] = 'Motor económico';
$this->params['breadcrumbs'][] = 'Preguntas';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/areas';
$this->params['ruta_breadcrumbs'][] = 'motor/preguntas';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Pregunta</label>
					<input class="form-control" type="text" name="pregunta" value="<?= $pregunta->pregunta ?>">
				</div>

				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Instrucciones</label>
					<textarea class="form-control" name="instrucciones"><?= $pregunta->instrucciones ?></textarea>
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