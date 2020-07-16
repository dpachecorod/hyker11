<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla_2/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css');
$this->registerCssFile('@web/css/plataforma/configuracion.css');

$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/plataforma/configuracion.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Configuración';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = '';

?>

<input type="hidden" id="id_cliente" value="<?= $cliente->id ?>">

<div class="card">
	<div class="card-body pt-5">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<img id="img_preview_foto" src="<?= file_exists($cliente->getPath()) ? $cliente->getUrl().'?t='.time() : Url::to('@web/images/logo_nav.jpg') ?>" data-toggle="modal" data-bigimage="<?= file_exists($cliente->getPath()) ? $cliente->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-target="#myModal" alt="profile-image" class="profile img_empresa">
			<div class="row">
				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Empresa</label>
						<input class="form-control" type="text" name="nombre" value="<?= $cliente->nombre ?>">
					</div>
				</div>

				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Sector</label>
						<select class="form-control single-select" name="id_sector">
							<?php foreach ($sectores as $sector) {
								$selected = '';
								if($cliente->id_sector == $sector->id)
									$selected = ' selected';
								echo '<option value="'.$sector->id.'"'.$selected.'>'.$sector->nombre.'</option>';
							} ?>
						</select>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Ingresos</label>
						<input class="form-control" type="number" name="ingresos" value="<?= $cliente->ingresos ?>">
					</div>
				</div>

				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Trabajadores</label>
						<input class="form-control" type="number" name="trabajadores" value="<?= $cliente->trabajadores ?>">
					</div>
				</div>

				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Rango de planeación</label>
						<div id="dateragne-picker">
           		<div class="input-daterange input-group">
              		<input type="text" class="form-control" name="fecha_inicio" value="<?= $planeacion->obtenerInicio() ?>" />
              		<div class="input-group-prepend bg-warning">
               			<span class="input-group-text">hasta</span>
              		</div>
              		<input type="text" class="form-control" name="fecha_fin" value="<?= $planeacion->obtenerFin() ?>" />
             	</div>
           	</div>
         	</div>
       	</div>

				<div class="col-lg-6">
					<div class="form-group">
						<label class="form-control-label">Tipo de empresa</label>
						<select class="form-control single-select" name="id_tipo_empresa">
							<option value="2"<?= $cliente->id_tipo_empresa == '2' ? ' selected' : '' ?>>Con fines de lucro</option>
							<option value="1"<?= $cliente->id_tipo_empresa == '1' ? ' selected' : '' ?>>Sin fines de lucro</option>
						</select>
					</div>
				</div>
			</div>

			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<form id="form_foto" action="" method="POST" enctype="multipart/form-data" style="display: inline;">
						<input type="file" id="input_foto_cliente" name="imagen_foto" class="d-none">
						<a href="javascript:void(0)" id="btn_abrir_input_foto" class="btn btn-<?= file_exists($cliente->getPath()) ? 'warning' : 'primary' ?>"><?= file_exists($cliente->getPath()) ? 'Cambiar imagen' : 'Cargar imagen' ?></a>
					</form>
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<img src="//media.tenor.com/images/556e9ff845b7dd0c62dcdbbb00babb4b/tenor.gif" alt="" id="image" class="img-fluid">
			</div>
		</div>
	</div>
</div>
