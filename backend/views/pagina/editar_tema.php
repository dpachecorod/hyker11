<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/pagina/editar_tema.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar tema';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = 'Aprende';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = 'pagina/aprende';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false, 'options' => ['enctype' => 'multipart/form-data']]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $tema->nombre ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Imágen</label>
					<div class="input-group mb-3">
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="imagen" name="imagen">
							<label class="custom-file-label" for="imagen">Cambiar imágen</label>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Descripción previa</label>
					<textarea class="form-control" name="previa" rows="3"><?= $tema->previa ?></textarea>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Contenido</label>
					<textarea id="contenido" name="contenido"><?= $tema->contenido ?></textarea>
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