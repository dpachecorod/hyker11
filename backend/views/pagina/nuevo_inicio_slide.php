<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/pagina/nuevo_inicio_slide.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Nuevo slide';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = 'Inicio';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false, 'options' => ['enctype' => 'multipart/form-data']]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Tipo de slide</label>
					<select class="form-control" name="tipo_slide">
						<option value="0">Imagen</option>
						<option value="1">Video</option>
					</select>
				</div>
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Orden</label>
					<select class="form-control" name="orden">
						<?php for ($i=1; $i <= $total_slides; $i++) { 
							echo '<option value="'.$i.'">'.$i.'</option>';
						} ?>
						<option value="<?= $total_slides + 1 ?>" selected><?= $total_slides + 1 ?></option>
					</select>
				</div>
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Imágen</label>
					<div class="input-group mb-3">
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="imagen" name="imagen">
							<label class="custom-file-label" for="imagen">Cargar imágen</label>
						</div>
					</div>
				</div>
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Video</label>
					<div class="input-group mb-3">
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="video" name="video">
							<label class="custom-file-label" for="video">Cargar video</label>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Titulo</label>
					<input class="form-control" type="text" name="titulo" value="">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Descripción</label>
					<textarea class="form-control" name="descripcion" rows="3"></textarea>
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