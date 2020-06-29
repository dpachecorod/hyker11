<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/mision/funcionamiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Funcionamiento';

$this->params['breadcrumbs'][] = 'Misión';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'mision/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<?php $form = ActiveForm::begin(['action' => ['mision/guardar-parametros'], 'enableClientScript' => false]); ?>
	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-question-circle"></i> <span>Preguntas</span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 1</label>
					<input type="text" class="form-control" id="pregunta_1" name="pregunta_1" value="<?= $parametros_mision->pregunta_1 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 2</label>
					<input type="text" class="form-control" id="pregunta_2" name="pregunta_2" value="<?= $parametros_mision->pregunta_2 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 3</label>
					<input type="text" class="form-control" id="pregunta_3" name="pregunta_3" value="<?= $parametros_mision->pregunta_3 ?>" />
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Pregunta 4</label>
					<input type="text" class="form-control" id="pregunta_4" name="pregunta_4" value="<?= $parametros_mision->pregunta_4 ?>" />
				</div>
			</div>
	  	</div>
	</div>

	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-question-circle"></i> <span>Instrucciones</span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones en misión</label>
					<textarea class="form-control" id="instrucciones_mision" name="instrucciones_mision"><?= $parametros_mision->instrucciones_mision ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Ayuda en misión</label>
					<textarea class="form-control" id="preguntas_mision" name="preguntas_mision"><?= $parametros_mision->preguntas_mision ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones en propósito</label>
					<textarea class="form-control" id="instrucciones_proposito" name="instrucciones_proposito"><?= $parametros_mision->instrucciones_proposito ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Ayuda en propósito</label>
					<textarea class="form-control" id="preguntas_proposito" name="preguntas_proposito"><?= $parametros_mision->preguntas_proposito ?></textarea>
				</div>
			</div>
	  	</div>
	</div>

	<div class="row">
		<div class="form-group text-right col-lg-12">
			<?php if(isset($session['permisos'][71])){ ?>
					<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
			<?php } ?>

		</div>
	</div>

<?php ActiveForm::end(); ?>
