<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/vision/funcionamiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Funcionamiento';

$this->params['breadcrumbs'][] = 'Visión';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'vision/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-question-circle"></i> <span>Preguntas</span>
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['vision/guardar-parametros'], 'enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 1</label>
					<input type="text" class="form-control" id="pregunta_1" name="pregunta_1" value="<?= $parametros_vision->pregunta_1 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 1</label>
					<input type="text" class="form-control" id="instrucciones_1" name="instrucciones_1" value="<?= $parametros_vision->instrucciones_1 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 2</label>
					<input type="text" class="form-control" id="pregunta_2" name="pregunta_2" value="<?= $parametros_vision->pregunta_2 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 2</label>
					<input type="text" class="form-control" id="instrucciones_2" name="instrucciones_2" value="<?= $parametros_vision->instrucciones_2 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 3</label>
					<input type="text" class="form-control" id="pregunta_3" name="pregunta_3" value="<?= $parametros_vision->pregunta_3 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 3</label>
					<input type="text" class="form-control" id="instrucciones_3" name="instrucciones_3" value="<?= $parametros_vision->instrucciones_3 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 4</label>
					<input type="text" class="form-control" id="pregunta_4" name="pregunta_4" value="<?= $parametros_vision->pregunta_4 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 4</label>
					<input type="text" class="form-control" id="instrucciones_4" name="instrucciones_4" value="<?= $parametros_vision->instrucciones_4 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 5</label>
					<input type="text" class="form-control" id="pregunta_5" name="pregunta_5" value="<?= $parametros_vision->pregunta_5 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 5</label>
					<input type="text" class="form-control" id="instrucciones_5" name="instrucciones_5" value="<?= $parametros_vision->instrucciones_5 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 6</label>
					<input type="text" class="form-control" id="pregunta_6" name="pregunta_6" value="<?= $parametros_vision->pregunta_6 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 6</label>
					<input type="text" class="form-control" id="instrucciones_6" name="instrucciones_6" value="<?= $parametros_vision->instrucciones_6 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 7</label>
					<input type="text" class="form-control" id="pregunta_7" name="pregunta_7" value="<?= $parametros_vision->pregunta_7 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 7</label>
					<input type="text" class="form-control" id="instrucciones_7" name="instrucciones_7" value="<?= $parametros_vision->instrucciones_7 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 8</label>
					<input type="text" class="form-control" id="pregunta_8" name="pregunta_8" value="<?= $parametros_vision->pregunta_8 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones 8</label>
					<input type="text" class="form-control" id="instrucciones_8" name="instrucciones_8" value="<?= $parametros_vision->instrucciones_8 ?>" />
				</div>

				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][76])){ ?>
							<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
