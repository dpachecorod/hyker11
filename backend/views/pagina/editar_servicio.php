<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/pagina/editar_servicio.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar servicio';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = 'Servicios';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = 'pagina/servicios';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false, 'options' => ['enctype' => 'multipart/form-data']]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $servicio->nombre ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Icono</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" id="icono_mostrar"><i class="<?= $servicio->icono ?>"></i></span>
						</div>
						<input class="form-control" type="text" id="icono" name="icono" value="<?= $servicio->icono ?>" readonly="readonly">
						<div class="input-group-append">
	                    	<button class="btn btn-primary" type="button" onclick="elegirIcono();">Elegir</button>
	                  	</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Descripción previa</label>
					<textarea class="form-control" name="previa" rows="3"><?= $servicio->previa ?></textarea>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Contenido</label>
					<textarea id="contenido" name="contenido"><?= $servicio->contenido ?></textarea>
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

<!--Icono Modal -->
<div class="modal fade" id="modalElegirIcono">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-primary">
			<div class="modal-header bg-primary">
				<h5 class="modal-title text-white">Elegir un icono</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body body_modal_iconos">
				<div class="icon">
					<section id="web-application">
						<h5>Web Application Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-address-book');"><i aria-hidden="true" class="fa fa-address-book"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-address-book-o');"><i aria-hidden="true" class="fa fa-address-book-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-address-card');"><i aria-hidden="true" class="fa fa-address-card"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-address-card-o');"><i aria-hidden="true" class="fa fa-address-card-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-adjust');"><i aria-hidden="true" class="fa fa-adjust"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-american-sign-language-interpreting');"><i aria-hidden="true" class="fa fa-american-sign-language-interpreting"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-anchor');"><i aria-hidden="true" class="fa fa-anchor"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-archive');"><i aria-hidden="true" class="fa fa-archive"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-area-chart');"><i aria-hidden="true" class="fa fa-area-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows');"><i aria-hidden="true" class="fa fa-arrows"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-h');"><i aria-hidden="true" class="fa fa-arrows-h"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-v');"><i aria-hidden="true" class="fa fa-arrows-v"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-asl-interpreting');"><i aria-hidden="true" class="fa fa-asl-interpreting"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-assistive-listening-systems');"><i aria-hidden="true" class="fa fa-assistive-listening-systems"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-asterisk');"><i aria-hidden="true" class="fa fa-asterisk"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-at');"><i aria-hidden="true" class="fa fa-at"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-audio-description');"><i aria-hidden="true" class="fa fa-audio-description"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-automobile');"><i aria-hidden="true" class="fa fa-automobile"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-balance-scale');"><i aria-hidden="true" class="fa fa-balance-scale"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ban');"><i aria-hidden="true" class="fa fa-ban"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bank');"><i aria-hidden="true" class="fa fa-bank"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();t onclick="seleccionarIcono('fa fa-bar-chart');""><i aria-hidden="true" class="fa fa-bar-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bar-chart-o');"><i aria-hidden="true" class="fa fa-bar-chart-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-barcode');"><i aria-hidden="true" class="fa fa-barcode"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bars');"><i aria-hidden="true" class="fa fa-bars"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bath');"><i aria-hidden="true" class="fa fa-bath"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bathtub');"><i aria-hidden="true" class="fa fa-bathtub"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery');"><i aria-hidden="true" class="fa fa-battery"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-0');"><i aria-hidden="true" class="fa fa-battery-0"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-2');"><i aria-hidden="true" class="fa fa-battery-2"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-3');"><i aria-hidden="true" class="fa fa-battery-3"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-4');"><i aria-hidden="true" class="fa fa-battery-4"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-empty');"><i aria-hidden="true" class="fa fa-battery-empty"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-full');"><i aria-hidden="true" class="fa fa-battery-full"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-half');"><i aria-hidden="true" class="fa fa-battery-half"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-quarter');"><i aria-hidden="true" class="fa fa-battery-quarter"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-battery-three-quarters');"><i aria-hidden="true" class="fa fa-battery-three-quarters"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bed');"><i aria-hidden="true" class="fa fa-bed"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-beer');"><i aria-hidden="true" class="fa fa-beer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bell');"><i aria-hidden="true" class="fa fa-bell"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bell-o');"><i aria-hidden="true" class="fa fa-bell-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bell-slash');"><i aria-hidden="true" class="fa fa-bell-slash"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bell-slash-o');"><i aria-hidden="true" class="fa fa-bell-slash-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bicycle');"><i aria-hidden="true" class="fa fa-bicycle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-binoculars');"><i aria-hidden="true" class="fa fa-binoculars"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-birthday-cake');"><i aria-hidden="true" class="fa fa-birthday-cake"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-blind');"><i aria-hidden="true" class="fa fa-blind"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bluetooth');"><i aria-hidden="true" class="fa fa-bluetooth"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href=".javascript:void();" onclick="seleccionarIcono('fa fa-bluetooth-b');"><i aria-hidden="true" class="fa fa-bluetooth-b"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bolt');"><i aria-hidden="true" class="fa fa-bolt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bomb');"><i aria-hidden="true" class="fa fa-bomb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-book');"><i aria-hidden="true" class="fa fa-book"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bookmark');"><i aria-hidden="true" class="fa fa-bookmark"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bookmark-o');"><i aria-hidden="true" class="fa fa-bookmark-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-braille');"><i aria-hidden="true" class="fa fa-braille"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-briefcase');"><i aria-hidden="true" class="fa fa-briefcase"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bug');"><i aria-hidden="true" class="fa fa-bug"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-building');"><i aria-hidden="true" class="fa fa-building"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-building-o');"><i aria-hidden="true" class="fa fa-building-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bullhorn');"><i aria-hidden="true" class="fa fa-bullhorn"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bullseye');"><i aria-hidden="true" class="fa fa-bullseye"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bus');"><i aria-hidden="true" class="fa fa-bus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cab');"><i aria-hidden="true" class="fa fa-cab"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calculator');"><i aria-hidden="true" class="fa fa-calculator"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar');"><i aria-hidden="true" class="fa fa-calendar"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar-check-o');"><i aria-hidden="true" class="fa fa-calendar-check-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar-minus-o');"><i aria-hidden="true" class="fa fa-calendar-minus-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar-o');"><i aria-hidden="true" class="fa fa-calendar-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar-plus-o');"><i aria-hidden="true" class="fa fa-calendar-plus-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-calendar-times-o');"><i aria-hidden="true" class="fa fa-calendar-times-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-camera');"><i aria-hidden="true" class="fa fa-camera"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-camera-retro');"><i aria-hidden="true" class="fa fa-camera-retro"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-car');"><i aria-hidden="true" class="fa fa-car"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-down');"><i aria-hidden="true" class="fa fa-caret-square-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-left');"><i aria-hidden="true" class="fa fa-caret-square-o-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-right');"><i aria-hidden="true" class="fa fa-caret-square-o-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-up');"><i aria-hidden="true" class="fa fa-caret-square-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cart-arrow-down');"><i aria-hidden="true" class="fa fa-cart-arrow-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cart-plus');"><i aria-hidden="true" class="fa fa-cart-plus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc');"><i aria-hidden="true" class="fa fa-cc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-certificate');"><i aria-hidden="true" class="fa fa-certificate"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check');"><i aria-hidden="true" class="fa fa-check"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-circle');"><i aria-hidden="true" class="fa fa-check-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-circle-o');"><i aria-hidden="true" class="fa fa-check-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-square');"><i aria-hidden="true" class="fa fa-check-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-square-o');"><i aria-hidden="true" class="fa fa-check-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-child');"><i aria-hidden="true" class="fa fa-child"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle');"><i aria-hidden="true" class="fa fa-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle-o');"><i aria-hidden="true" class="fa fa-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle-o-notch');"><i aria-hidden="true" class="fa fa-circle-o-notch"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle-thin');"><i aria-hidden="true" class="fa fa-circle-thin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-clock-o');"><i aria-hidden="true" class="fa fa-clock-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-clone');"><i aria-hidden="true" class="fa fa-clone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-close');"><i aria-hidden="true" class="fa fa-close"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cloud');"><i aria-hidden="true" class="fa fa-cloud"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cloud-download');"><i aria-hidden="true" class="fa fa-cloud-download"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cloud-upload');"><i aria-hidden="true" class="fa fa-cloud-upload"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-code');"><i aria-hidden="true" class="fa fa-code"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-code-fork');"><i aria-hidden="true" class="fa fa-code-fork"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-coffee');"><i aria-hidden="true" class="fa fa-coffee"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cog');"><i aria-hidden="true" class="fa fa-cog"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cogs');"><i aria-hidden="true" class="fa fa-cogs"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-comment');"><i aria-hidden="true" class="fa fa-comment"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-comment-o');"><i aria-hidden="true" class="fa fa-comment-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-commenting');"><i aria-hidden="true" class="fa fa-commenting"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-commenting-o');"><i aria-hidden="true" class="fa fa-commenting-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-comments');"><i aria-hidden="true" class="fa fa-comments"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-comments-o');"><i aria-hidden="true" class="fa fa-comments-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-compass');"><i aria-hidden="true" class="fa fa-compass"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-copyright');"><i aria-hidden="true" class="fa fa-copyright"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-creative-commons');"><i aria-hidden="true" class="fa fa-creative-commons"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-credit-card');"><i aria-hidden="true" class="fa fa-credit-card"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-credit-card-alt');"><i aria-hidden="true" class="fa fa-credit-card-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-crop');"><i aria-hidden="true" class="fa fa-crop"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-crosshairs');"><i aria-hidden="true" class="fa fa-crosshairs"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cube');"><i aria-hidden="true" class="fa fa-cube"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cubes');"><i aria-hidden="true" class="fa fa-cubes"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cutlery');"><i aria-hidden="true" class="fa fa-cutlery"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dashboard');"><i aria-hidden="true" class="fa fa-dashboard"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-database');"><i aria-hidden="true" class="fa fa-database"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-deaf');"><i aria-hidden="true" class="fa fa-deaf"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-deafness');"><i aria-hidden="true" class="fa fa-deafness"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-desktop');"><i aria-hidden="true" class="fa fa-desktop"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-diamond');"><i aria-hidden="true" class="fa fa-diamond"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dot-circle-o');"><i aria-hidden="true" class="fa fa-dot-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-download');"><i aria-hidden="true" class="fa fa-download"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-drivers-license');"><i aria-hidden="true" class="fa fa-drivers-license"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-drivers-license-o');"><i aria-hidden="true" class="fa fa-drivers-license-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-edit');"><i aria-hidden="true" class="fa fa-edit"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ellipsis-h');"><i aria-hidden="true" class="fa fa-ellipsis-h"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ellipsis-v');"><i aria-hidden="true" class="fa fa-ellipsis-v"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envelope');"><i aria-hidden="true" class="fa fa-envelope"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envelope-o');"><i aria-hidden="true" class="fa fa-envelope-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envelope-open');"><i aria-hidden="true" class="fa fa-envelope-open"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envelope-open-o');"><i aria-hidden="true" class="fa fa-envelope-open-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envelope-square');"><i aria-hidden="true" class="fa fa-envelope-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eraser');"><i aria-hidden="true" class="fa fa-eraser"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-exchange');"><i aria-hidden="true" class="fa fa-exchange"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-exclamation');"><i aria-hidden="true" class="fa fa-exclamation"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-exclamation-circle');"><i aria-hidden="true" class="fa fa-exclamation-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-exclamation-triangle');"><i aria-hidden="true" class="fa fa-exclamation-triangle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-external-link');"><i aria-hidden="true" class="fa fa-external-link"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-external-link-square');"><i aria-hidden="true" class="fa fa-external-link-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eye');"><i aria-hidden="true" class="fa fa-eye"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eye-slash');"><i aria-hidden="true" class="fa fa-eye-slash"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eyedropper');"><i aria-hidden="true" class="fa fa-eyedropper"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fax');"><i aria-hidden="true" class="fa fa-fax"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-feed');"><i aria-hidden="true" class="fa fa-feed"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-female');"><i aria-hidden="true" class="fa fa-female"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fighter-jet');"><i aria-hidden="true" class="fa fa-fighter-jet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-archive-o');"><i aria-hidden="true" class="fa fa-file-archive-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-audio-o');"><i aria-hidden="true" class="fa fa-file-audio-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-code-o');"><i aria-hidden="true" class="fa fa-file-code-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-excel-o');"><i aria-hidden="true" class="fa fa-file-excel-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-image-o');"><i aria-hidden="true" class="fa fa-file-image-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-movie-o');"><i aria-hidden="true" class="fa fa-file-movie-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-pdf-o');"><i aria-hidden="true" class="fa fa-file-pdf-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-photo-o');"><i aria-hidden="true" class="fa fa-file-photo-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-picture-o');"><i aria-hidden="true" class="fa fa-file-picture-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-powerpoint-o');"><i aria-hidden="true" class="fa fa-file-powerpoint-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-sound-o');"><i aria-hidden="true" class="fa fa-file-sound-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-video-o');"><i aria-hidden="true" class="fa fa-file-video-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-word-o');"><i aria-hidden="true" class="fa fa-file-word-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-zip-o');"><i aria-hidden="true" class="fa fa-file-zip-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-film');"><i aria-hidden="true" class="fa fa-film"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-filter');"><i aria-hidden="true" class="fa fa-filter"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fire');"><i aria-hidden="true" class="fa fa-fire"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fire-extinguisher');"><i aria-hidden="true" class="fa fa-fire-extinguisher"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flag');"><i aria-hidden="true" class="fa fa-flag"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flag-checkered');"><i aria-hidden="true" class="fa fa-flag-checkered"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flag-o');"><i aria-hidden="true" class="fa fa-flag-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flash');"><i aria-hidden="true" class="fa fa-flash"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flask');"><i aria-hidden="true" class="fa fa-flask"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-folder');"><i aria-hidden="true" class="fa fa-folder"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-folder-o');"><i aria-hidden="true" class="fa fa-folder-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-folder-open');"><i aria-hidden="true" class="fa fa-folder-open"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-folder-open-o');"><i aria-hidden="true" class="fa fa-folder-open-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-frown-o');"><i aria-hidden="true" class="fa fa-frown-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-futbol-o');"><i aria-hidden="true" class="fa fa-futbol-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gamepad');"><i aria-hidden="true" class="fa fa-gamepad"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gavel');"><i aria-hidden="true" class="fa fa-gavel"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gear');"><i aria-hidden="true" class="fa fa-gear"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gears');"><i aria-hidden="true" class="fa fa-gears"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gift');"><i aria-hidden="true" class="fa fa-gift"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-glass');"><i aria-hidden="true" class="fa fa-glass"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-globe');"><i aria-hidden="true" class="fa fa-globe"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-graduation-cap');"><i aria-hidden="true" class="fa fa-graduation-cap"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-group');"><i aria-hidden="true" class="fa fa-group"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-grab-o');"><i aria-hidden="true" class="fa fa-hand-grab-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-lizard-o');"><i aria-hidden="true" class="fa fa-hand-lizard-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-paper-o');"><i aria-hidden="true" class="fa fa-hand-paper-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-peace-o');"><i aria-hidden="true" class="fa fa-hand-peace-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-pointer-o');"><i aria-hidden="true" class="fa fa-hand-pointer-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-rock-o');"><i aria-hidden="true" class="fa fa-hand-rock-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-scissors-o');"><i aria-hidden="true" class="fa fa-hand-scissors-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-spock-o');"><i aria-hidden="true" class="fa fa-hand-spock-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-stop-o');"><i aria-hidden="true" class="fa fa-hand-stop-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-handshake-o');"><i aria-hidden="true" class="fa fa-handshake-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hard-of-hearing');"><i aria-hidden="true" class="fa fa-hard-of-hearing"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hashtag');"><i aria-hidden="true" class="fa fa-hashtag"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hdd-o');"><i aria-hidden="true" class="fa fa-hdd-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-headphones');"><i aria-hidden="true" class="fa fa-headphones"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heart');"><i aria-hidden="true" class="fa fa-heart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heart-o');"><i aria-hidden="true" class="fa fa-heart-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heartbeat');"><i aria-hidden="true" class="fa fa-heartbeat"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-history');"><i aria-hidden="true" class="fa fa-history"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-home');"><i aria-hidden="true" class="fa fa-home"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hotel');"><i aria-hidden="true" class="fa fa-hotel"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass');"><i aria-hidden="true" class="fa fa-hourglass"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-1');"><i aria-hidden="true" class="fa fa-hourglass-1"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-2');"><i aria-hidden="true" class="fa fa-hourglass-2"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-3');"><i aria-hidden="true" class="fa fa-hourglass-3"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-end');"><i aria-hidden="true" class="fa fa-hourglass-end"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-half');"><i aria-hidden="true" class="fa fa-hourglass-half"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-o');"><i aria-hidden="true" class="fa fa-hourglass-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hourglass-start');"><i aria-hidden="true" class="fa fa-hourglass-start"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-i-cursor');"><i aria-hidden="true" class="fa fa-i-cursor"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-id-badge');"><i aria-hidden="true" class="fa fa-id-badge"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-id-card');"><i aria-hidden="true" class="fa fa-id-card"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-id-card-o');"><i aria-hidden="true" class="fa fa-id-card-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-image');"><i aria-hidden="true" class="fa fa-image"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-inbox');"><i aria-hidden="true" class="fa fa-inbox"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-industry');"><i aria-hidden="true" class="fa fa-industry"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-info');"><i aria-hidden="true" class="fa fa-info"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-info-circle');"><i aria-hidden="true" class="fa fa-info-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-institution');"><i aria-hidden="true" class="fa fa-institution"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-key');"><i aria-hidden="true" class="fa fa-key"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-keyboard-o');"><i aria-hidden="true" class="fa fa-keyboard-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-language');"><i aria-hidden="true" class="fa fa-language"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-laptop');"><i aria-hidden="true" class="fa fa-laptop"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-leaf');"><i aria-hidden="true" class="fa fa-leaf"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-legal');"><i aria-hidden="true" class="fa fa-legal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-lemon-o');"><i aria-hidden="true" class="fa fa-lemon-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-level-down');"><i aria-hidden="true" class="fa fa-level-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-level-up');"><i aria-hidden="true" class="fa fa-level-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-life-bouy');"><i aria-hidden="true" class="fa fa-life-bouy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-life-buoy');"><i aria-hidden="true" class="fa fa-life-buoy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-life-ring');"><i aria-hidden="true" class="fa fa-life-ring"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-life-saver');"><i aria-hidden="true" class="fa fa-life-saver"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-lightbulb-o');"><i aria-hidden="true" class="fa fa-lightbulb-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-line-chart');"><i aria-hidden="true" class="fa fa-line-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-location-arrow');"><i aria-hidden="true" class="fa fa-location-arrow"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-lock');"><i aria-hidden="true" class="fa fa-lock"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-low-vision');"><i aria-hidden="true" class="fa fa-low-vision"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-magic');"><i aria-hidden="true" class="fa fa-magic"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-magnet');"><i aria-hidden="true" class="fa fa-magnet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mail-forward');"><i aria-hidden="true" class="fa fa-mail-forward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mail-reply');"><i aria-hidden="true" class="fa fa-mail-reply"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mail-reply-all');"><i aria-hidden="true" class="fa fa-mail-reply-all"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-male');"><i aria-hidden="true" class="fa fa-male"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-map');"><i aria-hidden="true" class="fa fa-map"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-map-marker');"><i aria-hidden="true" class="fa fa-map-marker"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-map-o');"><i aria-hidden="true" class="fa fa-map-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-map-pin');"><i aria-hidden="true" class="fa fa-map-pin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-map-signs');"><i aria-hidden="true" class="fa fa-map-signs"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-meh-o');"><i aria-hidden="true" class="fa fa-meh-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-microchip');"><i aria-hidden="true" class="fa fa-microchip"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-microphone');"><i aria-hidden="true" class="fa fa-microphone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-microphone-slash');"><i aria-hidden="true" class="fa fa-microphone-slash"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus');"><i aria-hidden="true" class="fa fa-minus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus-circle');"><i aria-hidden="true" class="fa fa-minus-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus-square');"><i aria-hidden="true" class="fa fa-minus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus-square-o');"><i aria-hidden="true" class="fa fa-minus-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mobile');"><i aria-hidden="true" class="fa fa-mobile"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mobile-phone');"><i aria-hidden="true" class="fa fa-mobile-phone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-money');"><i aria-hidden="true" class="fa fa-money"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-moon-o');"><i aria-hidden="true" class="fa fa-moon-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mortar-board');"><i aria-hidden="true" class="fa fa-mortar-board"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-motorcycle');"><i aria-hidden="true" class="fa fa-motorcycle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mouse-pointer');"><i aria-hidden="true" class="fa fa-mouse-pointer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-music');"><i aria-hidden="true" class="fa fa-music"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-navicon');"><i aria-hidden="true" class="fa fa-navicon"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-newspaper-o');"><i aria-hidden="true" class="fa fa-newspaper-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-object-group');"><i aria-hidden="true" class="fa fa-object-group"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-object-ungroup');"><i aria-hidden="true" class="fa fa-object-ungroup"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paint-brush');"><i aria-hidden="true" class="fa fa-paint-brush"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paper-plane');"><i aria-hidden="true" class="fa fa-paper-plane"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paper-plane-o');"><i aria-hidden="true" class="fa fa-paper-plane-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paw');"><i aria-hidden="true" class="fa fa-paw"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pencil');"><i aria-hidden="true" class="fa fa-pencil"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pencil-square');"><i aria-hidden="true" class="fa fa-pencil-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pencil-square-o');"><i aria-hidden="true" class="fa fa-pencil-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-percent');"><i aria-hidden="true" class="fa fa-percent"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-phone');"><i aria-hidden="true" class="fa fa-phone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-phone-square');"><i aria-hidden="true" class="fa fa-phone-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-photo');"><i aria-hidden="true" class="fa fa-photo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-picture-o');"><i aria-hidden="true" class="fa fa-picture-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pie-chart');"><i aria-hidden="true" class="fa fa-pie-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plane');"><i aria-hidden="true" class="fa fa-plane"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plug');"><i aria-hidden="true" class="fa fa-plug"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus');"><i aria-hidden="true" class="fa fa-plus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-circle');"><i aria-hidden="true" class="fa fa-plus-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-square');"><i aria-hidden="true" class="fa fa-plus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-square-o');"><i aria-hidden="true" class="fa fa-plus-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-podcast');"><i aria-hidden="true" class="fa fa-podcast"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-power-off');"><i aria-hidden="true" class="fa fa-power-off"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-print');"><i aria-hidden="true" class="fa fa-print"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-puzzle-piece');"><i aria-hidden="true" class="fa fa-puzzle-piece"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-qrcode');"><i aria-hidden="true" class="fa fa-qrcode"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-question');"><i aria-hidden="true" class="fa fa-question"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-question-circle');"><i aria-hidden="true" class="fa fa-question-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-question-circle-o');"><i aria-hidden="true" class="fa fa-question-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-quote-left');"><i aria-hidden="true" class="fa fa-quote-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-quote-right');"><i aria-hidden="true" class="fa fa-quote-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-random');"><i aria-hidden="true" class="fa fa-random"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-recycle');"><i aria-hidden="true" class="fa fa-recycle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-refresh');"><i aria-hidden="true" class="fa fa-refresh"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-registered');"><i aria-hidden="true" class="fa fa-registered"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-remove');"><i aria-hidden="true" class="fa fa-remove"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reorder');"><i aria-hidden="true" class="fa fa-reorder"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reply');"><i aria-hidden="true" class="fa fa-reply"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reply-all');"><i aria-hidden="true" class="fa fa-reply-all"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-retweet');"><i aria-hidden="true" class="fa fa-retweet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-road');"><i aria-hidden="true" class="fa fa-road"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rocket');"><i aria-hidden="true" class="fa fa-rocket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rss');"><i aria-hidden="true" class="fa fa-rss"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rss-square');"><i aria-hidden="true" class="fa fa-rss-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-s15');"><i aria-hidden="true" class="fa fa-s15"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-search');"><i aria-hidden="true" class="fa fa-search"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-search-minus');"><i aria-hidden="true" class="fa fa-search-minus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-search-plus');"><i aria-hidden="true" class="fa fa-search-plus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-send');"><i aria-hidden="true" class="fa fa-send"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-send-o');"><i aria-hidden="true" class="fa fa-send-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-server');"><i aria-hidden="true" class="fa fa-server"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share');"><i aria-hidden="true" class="fa fa-share"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-alt');"><i aria-hidden="true" class="fa fa-share-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-alt-square');"><i aria-hidden="true" class="fa fa-share-alt-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-square');"><i aria-hidden="true" class="fa fa-share-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-square-o');"><i aria-hidden="true" class="fa fa-share-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shield');"><i aria-hidden="true" class="fa fa-shield"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ship');"><i aria-hidden="true" class="fa fa-ship"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shopping-bag');"><i aria-hidden="true" class="fa fa-shopping-bag"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shopping-basket');"><i aria-hidden="true" class="fa fa-shopping-basket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shopping-cart');"><i aria-hidden="true" class="fa fa-shopping-cart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shower');"><i aria-hidden="true" class="fa fa-shower"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sign-in');"><i aria-hidden="true" class="fa fa-sign-in"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sign-language');"><i aria-hidden="true" class="fa fa-sign-language"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sign-out');"><i aria-hidden="true" class="fa fa-sign-out"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-signal');"><i aria-hidden="true" class="fa fa-signal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-signing');"><i aria-hidden="true" class="fa fa-signing"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sitemap');"><i aria-hidden="true" class="fa fa-sitemap"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sliders');"><i aria-hidden="true" class="fa fa-sliders"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-smile-o');"><i aria-hidden="true" class="fa fa-smile-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-snowflake-o');"><i aria-hidden="true" class="fa fa-snowflake-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-soccer-ball-o');"><i aria-hidden="true" class="fa fa-soccer-ball-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort');"><i aria-hidden="true" class="fa fa-sort"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-alpha-asc');"><i aria-hidden="true" class="fa fa-sort-alpha-asc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-alpha-desc');"><i aria-hidden="true" class="fa fa-sort-alpha-desc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-amount-asc');"><i aria-hidden="true" class="fa fa-sort-amount-asc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-amount-desc');"><i aria-hidden="true" class="fa fa-sort-amount-desc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-asc');"><i aria-hidden="true" class="fa fa-sort-asc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-desc');"><i aria-hidden="true" class="fa fa-sort-desc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-down');"><i aria-hidden="true" class="fa fa-sort-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-numeric-asc');"><i aria-hidden="true" class="fa fa-sort-numeric-asc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-numeric-desc');"><i aria-hidden="true" class="fa fa-sort-numeric-desc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sort-up');"><i aria-hidden="true" class="fa fa-sort-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-space-shuttle');"><i aria-hidden="true" class="fa fa-space-shuttle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-spinner');"><i aria-hidden="true" class="fa fa-spinner"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-spoon');"><i aria-hidden="true" class="fa fa-spoon"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-square');"><i aria-hidden="true" class="fa fa-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-square-o');"><i aria-hidden="true" class="fa fa-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star');"><i aria-hidden="true" class="fa fa-star"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star-half');"><i aria-hidden="true" class="fa fa-star-half"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star-half-empty');"><i aria-hidden="true" class="fa fa-star-half-empty"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star-half-full');"><i aria-hidden="true" class="fa fa-star-half-full"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star-half-o');"><i aria-hidden="true" class="fa fa-star-half-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-star-o');"><i aria-hidden="true" class="fa fa-star-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sticky-note');"><i aria-hidden="true" class="fa fa-sticky-note"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sticky-note-o');"><i aria-hidden="true" class="fa fa-sticky-note-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-street-view');"><i aria-hidden="true" class="fa fa-street-view"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-suitcase');"><i aria-hidden="true" class="fa fa-suitcase"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sun-o');"><i aria-hidden="true" class="fa fa-sun-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-support');"><i aria-hidden="true" class="fa fa-support"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tablet');"><i aria-hidden="true" class="fa fa-tablet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tachometer');"><i aria-hidden="true" class="fa fa-tachometer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tag');"><i aria-hidden="true" class="fa fa-tag"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tags');"><i aria-hidden="true" class="fa fa-tags"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tasks');"><i aria-hidden="true" class="fa fa-tasks"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-taxi');"><i aria-hidden="true" class="fa fa-taxi"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-television');"><i aria-hidden="true" class="fa fa-television"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-terminal');"><i aria-hidden="true" class="fa fa-terminal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer');"><i aria-hidden="true" class="fa fa-thermometer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-0');"><i aria-hidden="true" class="fa fa-thermometer-0"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-1');"><i aria-hidden="true" class="fa fa-thermometer-1"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-2');"><i aria-hidden="true" class="fa fa-thermometer-2"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-3');"><i aria-hidden="true" class="fa fa-thermometer-3"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-4');"><i aria-hidden="true" class="fa fa-thermometer-4"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-empty');"><i aria-hidden="true" class="fa fa-thermometer-empty"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-full');"><i aria-hidden="true" class="fa fa-thermometer-full"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-half');"><i aria-hidden="true" class="fa fa-thermometer-half"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-quarter');"><i aria-hidden="true" class="fa fa-thermometer-quarter"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thermometer-three-quarters');"><i aria-hidden="true" class="fa fa-thermometer-three-quarters"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumb-tack');"><i aria-hidden="true" class="fa fa-thumb-tack"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-down');"><i aria-hidden="true" class="fa fa-thumbs-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-o-down');"><i aria-hidden="true" class="fa fa-thumbs-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-o-up');"><i aria-hidden="true" class="fa fa-thumbs-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-up');"><i aria-hidden="true" class="fa fa-thumbs-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ticket');"><i aria-hidden="true" class="fa fa-ticket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-times');"><i aria-hidden="true" class="fa fa-times"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-times-circle');"><i aria-hidden="true" class="fa fa-times-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-times-circle-o');"><i aria-hidden="true" class="fa fa-times-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-times-rectangle');"><i aria-hidden="true" class="fa fa-times-rectangle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-times-rectangle-o');"><i aria-hidden="true" class="fa fa-times-rectangle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tint');"><i aria-hidden="true" class="fa fa-tint"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-down');"><i aria-hidden="true" class="fa fa-toggle-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-left');"><i aria-hidden="true" class="fa fa-toggle-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-off');"><i aria-hidden="true" class="fa fa-toggle-off"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-on');"><i aria-hidden="true" class="fa fa-toggle-on"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-right');"><i aria-hidden="true" class="fa fa-toggle-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-up');"><i aria-hidden="true" class="fa fa-toggle-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-trademark');"><i aria-hidden="true" class="fa fa-trademark"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-trash');"><i aria-hidden="true" class="fa fa-trash"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-trash-o');"><i aria-hidden="true" class="fa fa-trash-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tree');"><i aria-hidden="true" class="fa fa-tree"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-trophy');"><i aria-hidden="true" class="fa fa-trophy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-truck');"><i aria-hidden="true" class="fa fa-truck"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tty');"><i aria-hidden="true" class="fa fa-tty"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tv');"><i aria-hidden="true" class="fa fa-tv"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-umbrella');"><i aria-hidden="true" class="fa fa-umbrella"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-universal-access');"><i aria-hidden="true" class="fa fa-universal-access"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-university');"><i aria-hidden="true" class="fa fa-university"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-unlock');"><i aria-hidden="true" class="fa fa-unlock"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-unlock-alt');"><i aria-hidden="true" class="fa fa-unlock-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-unsorted');"><i aria-hidden="true" class="fa fa-unsorted"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-upload');"><i aria-hidden="true" class="fa fa-upload"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user');"><i aria-hidden="true" class="fa fa-user"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-circle');"><i aria-hidden="true" class="fa fa-user-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-circle-o');"><i aria-hidden="true" class="fa fa-user-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-o');"><i aria-hidden="true" class="fa fa-user-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-secret');"><i aria-hidden="true" class="fa fa-user-secret"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-times');"><i aria-hidden="true" class="fa fa-user-times"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-users');"><i aria-hidden="true" class="fa fa-users"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vcard');"><i aria-hidden="true" class="fa fa-vcard"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vcard-o');"><i aria-hidden="true" class="fa fa-vcard-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-video-camera');"><i aria-hidden="true" class="fa fa-video-camera"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-volume-control-phone');"><i aria-hidden="true" class="fa fa-volume-control-phone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-volume-down');"><i aria-hidden="true" class="fa fa-volume-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-volume-off');"><i aria-hidden="true" class="fa fa-volume-off"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-volume-up');"><i aria-hidden="true" class="fa fa-volume-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-warning');"><i aria-hidden="true" class="fa fa-warning"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair');"><i aria-hidden="true" class="fa fa-wheelchair"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair-alt');"><i aria-hidden="true" class="fa fa-wheelchair-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wifi');"><i aria-hidden="true" class="fa fa-wifi"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-window-close');"><i aria-hidden="true" class="fa fa-window-close"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-window-close-o');"><i aria-hidden="true" class="fa fa-window-close-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-window-maximize');"><i aria-hidden="true" class="fa fa-window-maximize"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-window-minimize');"><i aria-hidden="true" class="fa fa-window-minimize"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-window-restore');"><i aria-hidden="true" class="fa fa-window-restore"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wrench');"><i aria-hidden="true" class="fa fa-wrench"></i></a>
							</div>
						</div>
					</section>
					<section id="accessibility">
						<h5>Accessibility Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-american-sign-language-interpreting');"><i aria-hidden="true" class="fa fa-american-sign-language-interpreting"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-asl-interpreting');"><i aria-hidden="true" class="fa fa-asl-interpreting"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-assistive-listening-systems');"><i aria-hidden="true" class="fa fa-assistive-listening-systems"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-audio-description');"><i aria-hidden="true" class="fa fa-audio-description"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-blind');"><i aria-hidden="true" class="fa fa-blind"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-braille');"><i aria-hidden="true" class="fa fa-braille"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc');"><i aria-hidden="true" class="fa fa-cc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-deaf');"><i aria-hidden="true" class="fa fa-deaf"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-deafness');"><i aria-hidden="true" class="fa fa-deafness"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hard-of-hearing');"><i aria-hidden="true" class="fa fa-hard-of-hearing"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-low-vision');"><i aria-hidden="true" class="fa fa-low-vision"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-question-circle-o');"><i aria-hidden="true" class="fa fa-question-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sign-language');"><i aria-hidden="true" class="fa fa-sign-language"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-signing');"><i aria-hidden="true" class="fa fa-signing"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tty');"><i aria-hidden="true" class="fa fa-tty"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-universal-access');"><i aria-hidden="true" class="fa fa-universal-access"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-volume-control-phone');"><i aria-hidden="true" class="fa fa-volume-control-phone"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair');"><i aria-hidden="true" class="fa fa-wheelchair"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair-alt');"><i aria-hidden="true" class="fa fa-wheelchair-alt"></i></a>
							</div>
						</div>
					</section>
					<section id="hand">
						<h5>Hand Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-grab-o');"><i aria-hidden="true" class="fa fa-hand-grab-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-lizard-o');"><i aria-hidden="true" class="fa fa-hand-lizard-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-down');"><i aria-hidden="true" class="fa fa-hand-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-left');"><i aria-hidden="true" class="fa fa-hand-o-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-right');"><i aria-hidden="true" class="fa fa-hand-o-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-up');"><i aria-hidden="true" class="fa fa-hand-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-paper-o');"><i aria-hidden="true" class="fa fa-hand-paper-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-peace-o');"><i aria-hidden="true" class="fa fa-hand-peace-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-pointer-o');"><i aria-hidden="true" class="fa fa-hand-pointer-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-rock-o');"><i aria-hidden="true" class="fa fa-hand-rock-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-scissors-o');"><i aria-hidden="true" class="fa fa-hand-scissors-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-spock-o');"><i aria-hidden="true" class="fa fa-hand-spock-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-stop-o');"><i aria-hidden="true" class="fa fa-hand-stop-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-o-down');"><i aria-hidden="true" class="fa fa-thumbs-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-o-up');"><i aria-hidden="true" class="fa fa-thumbs-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-thumbs-up');"><i aria-hidden="true" class="fa fa-thumbs-up"></i></a>
							</div>
						</div>
					</section>
					<section id="transportation">
						<h5>Transportation Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ambulance');"><i aria-hidden="true" class="fa fa-ambulance"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-automobile');"><i aria-hidden="true" class="fa fa-automobile"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bicycle');"><i aria-hidden="true" class="fa fa-bicycle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bus');"><i aria-hidden="true" class="fa fa-bus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cab');"><i aria-hidden="true" class="fa fa-cab"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-car');"><i aria-hidden="true" class="fa fa-car"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fighter-jet');"><i aria-hidden="true" class="fa fa-fighter-jet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-motorcycle');"><i aria-hidden="true" class="fa fa-motorcycle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plane');"><i aria-hidden="true" class="fa fa-plane"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rocket');"><i aria-hidden="true" class="fa fa-rocket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ship');"><i aria-hidden="true" class="fa fa-ship"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-space-shuttle');"><i aria-hidden="true" class="fa fa-space-shuttle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-subway');"><i aria-hidden="true" class="fa fa-subway"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-taxi');"><i aria-hidden="true" class="fa fa-taxi"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-train');"><i aria-hidden="true" class="fa fa-train"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-truck');"><i aria-hidden="true" class="fa fa-truck"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair');"><i aria-hidden="true" class="fa fa-wheelchair"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair-alt');"><i aria-hidden="true" class="fa fa-wheelchair-alt"></i></a>
							</div>
						</div>
					</section>
					<section id="gender">
						<h5>Gender Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-genderless');"><i aria-hidden="true" class="fa fa-genderless"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-intersex');"><i aria-hidden="true" class="fa fa-intersex"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mars');"><i aria-hidden="true" class="fa fa-mars"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mars-double');"><i aria-hidden="true" class="fa fa-mars-double"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mars-stroke');"><i aria-hidden="true" class="fa fa-mars-stroke"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mars-stroke-h');"><i aria-hidden="true" class="fa fa-mars-stroke-h"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mars-stroke-v');"><i aria-hidden="true" class="fa fa-mars-stroke-v"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mercury');"><i aria-hidden="true" class="fa fa-mercury"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-neuter');"><i aria-hidden="true" class="fa fa-neuter"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-transgender');"><i aria-hidden="true" class="fa fa-transgender"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-transgender-alt');"><i aria-hidden="true" class="fa fa-transgender-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-venus');"><i aria-hidden="true" class="fa fa-venus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-venus-double');"><i aria-hidden="true" class="fa fa-venus-double"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-venus-mars');"><i aria-hidden="true" class="fa fa-venus-mars"></i></a>
							</div>
						</div>
					</section>
					<section id="file-type">
						<h5>File Type Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file');"><i aria-hidden="true" class="fa fa-file"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-archive-o');"><i aria-hidden="true" class="fa fa-file-archive-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-audio-o');"><i aria-hidden="true" class="fa fa-file-audio-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-code-o');"><i aria-hidden="true" class="fa fa-file-code-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-excel-o');"><i aria-hidden="true" class="fa fa-file-excel-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-image-o');"><i aria-hidden="true" class="fa fa-file-image-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-movie-o');"><i aria-hidden="true" class="fa fa-file-movie-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-o');"><i aria-hidden="true" class="fa fa-file-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-pdf-o');"><i aria-hidden="true" class="fa fa-file-pdf-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-photo-o');"><i aria-hidden="true" class="fa fa-file-photo-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-picture-o');"><i aria-hidden="true" class="fa fa-file-picture-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-powerpoint-o');"><i aria-hidden="true" class="fa fa-file-powerpoint-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-sound-o');"><i aria-hidden="true" class="fa fa-file-sound-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-text');"><i aria-hidden="true" class="fa fa-file-text"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-text-o');"><i aria-hidden="true" class="fa fa-file-text-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-video-o');"><i aria-hidden="true" class="fa fa-file-video-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-word-o');"><i aria-hidden="true" class="fa fa-file-word-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-zip-o');"><i aria-hidden="true" class="fa fa-file-zip-o"></i></a>
							</div>
						</div>
					</section>
					<section id="spinner">
						<h5>Spinner Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle-o-notch');"><i aria-hidden="true" class="fa fa-circle-o-notch"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cog');"><i aria-hidden="true" class="fa fa-cog"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gear');"><i aria-hidden="true" class="fa fa-gear"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-refresh');"><i aria-hidden="true" class="fa fa-refresh"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-spinner');"><i aria-hidden="true" class="fa fa-spinner"></i></a>
							</div>
						</div>
					</section>
					<section id="form-control">
						<h5>Form Control Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-square');"><i aria-hidden="true" class="fa fa-check-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-check-square-o');"><i aria-hidden="true" class="fa fa-check-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle');"><i aria-hidden="true" class="fa fa-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-circle-o');"><i aria-hidden="true" class="fa fa-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href=".javascript:void();" onclick="seleccionarIcono('fa fa-dot-circle-o');"><i aria-hidden="true" class="fa fa-dot-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus-square');"><i aria-hidden="true" class="fa fa-minus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-minus-square-o');"><i aria-hidden="true" class="fa fa-minus-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-square');"><i aria-hidden="true" class="fa fa-plus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-square-o');"><i aria-hidden="true" class="fa fa-plus-square-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-square');"><i aria-hidden="true" class="fa fa-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-square-o');"><i aria-hidden="true" class="fa fa-square-o"></i></a>
							</div>
						</div>
					</section>
					<section id="payment">
						<h5>Payment Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-amex');"><i aria-hidden="true" class="fa fa-cc-amex"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-diners-club');"><i aria-hidden="true" class="fa fa-cc-diners-club"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-discover');"><i aria-hidden="true" class="fa fa-cc-discover"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-jcb');"><i aria-hidden="true" class="fa fa-cc-jcb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-mastercard');"><i aria-hidden="true" class="fa fa-cc-mastercard"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-paypal');"><i aria-hidden="true" class="fa fa-cc-paypal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-stripe');"><i aria-hidden="true" class="fa fa-cc-stripe"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-visa');"><i aria-hidden="true" class="fa fa-cc-visa"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-credit-card');"><i aria-hidden="true" class="fa fa-credit-card"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-credit-card-alt');"><i aria-hidden="true" class="fa fa-credit-card-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-wallet');"><i aria-hidden="true" class="fa fa-google-wallet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paypal');"><i aria-hidden="true" class="fa fa-paypal"></i></a>
							</div>
						</div>
					</section>
					<section id="chart">
						<h5>Chart Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-area-chart');"><i aria-hidden="true" class="fa fa-area-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bar-chart');"><i aria-hidden="true" class="fa fa-bar-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bar-chart-o');"><i aria-hidden="true" class="fa fa-bar-chart-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-line-chart');"><i aria-hidden="true" class="fa fa-line-chart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pie-chart');"><i aria-hidden="true" class="fa fa-pie-chart"></i></a>
							</div>
						</div>
					</section>
					<section id="currency">
						<h5>Currency Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bitcoin');"><i aria-hidden="true" class="fa fa-bitcoin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-btc');"><i aria-hidden="true" class="fa fa-btc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cny');"><i aria-hidden="true" class="fa fa-cny"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dollar');"><i aria-hidden="true" class="fa fa-dollar"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eur');"><i aria-hidden="true" class="fa fa-eur"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-euro');"><i aria-hidden="true" class="fa fa-euro"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gbp');"><i aria-hidden="true" class="fa fa-gbp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gg');"><i aria-hidden="true" class="fa fa-gg"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gg-circle');"><i aria-hidden="true" class="fa fa-gg-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ils');"><i aria-hidden="true" class="fa fa-ils"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-inr');"><i aria-hidden="true" class="fa fa-inr"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-jpy');"><i aria-hidden="true" class="fa fa-jpy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-krw');"><i aria-hidden="true" class="fa fa-krw"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-money');"><i aria-hidden="true" class="fa fa-money"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rmb');"><i aria-hidden="true" class="fa fa-rmb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rouble');"><i aria-hidden="true" class="fa fa-rouble"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rub');"><i aria-hidden="true" class="fa fa-rub"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ruble');"><i aria-hidden="true" class="fa fa-ruble"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rupee');"><i aria-hidden="true" class="fa fa-rupee"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shekel');"><i aria-hidden="true" class="fa fa-shekel"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sheqel');"><i aria-hidden="true" class="fa fa-sheqel"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-try');"><i aria-hidden="true" class="fa fa-try"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-turkish-lira');"><i aria-hidden="true" class="fa fa-turkish-lira"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-usd');"><i aria-hidden="true" class="fa fa-usd"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-viacoin');"><i aria-hidden="true" class="fa fa-viacoin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-won');"><i aria-hidden="true" class="fa fa-won"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yen');"><i aria-hidden="true" class="fa fa-yen"></i></a>
							</div>
						</div>
					</section>
					<section id="text-editor">
						<h5>Text Editor Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-align-center');"><i aria-hidden="true" class="fa fa-align-center"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-align-justify');"><i aria-hidden="true" class="fa fa-align-justify"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-align-left');"><i aria-hidden="true" class="fa fa-align-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-align-right');"><i aria-hidden="true" class="fa fa-align-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bold');"><i aria-hidden="true" class="fa fa-bold"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chain');"><i aria-hidden="true" class="fa fa-chain"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chain-broken');"><i aria-hidden="true" class="fa fa-chain-broken"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-clipboard');"><i aria-hidden="true" class="fa fa-clipboard"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-columns');"><i aria-hidden="true" class="fa fa-columns"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-copy');"><i aria-hidden="true" class="fa fa-copy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cut');"><i aria-hidden="true" class="fa fa-cut"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dedent');"><i aria-hidden="true" class="fa fa-dedent"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eraser');"><i aria-hidden="true" class="fa fa-eraser"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file');"><i aria-hidden="true" class="fa fa-file"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-o');"><i aria-hidden="true" class="fa fa-file-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-text');"><i aria-hidden="true" class="fa fa-file-text"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-file-text-o');"><i aria-hidden="true" class="fa fa-file-text-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-files-o');"><i aria-hidden="true" class="fa fa-files-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-floppy-o');"><i aria-hidden="true" class="fa fa-floppy-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-font');"><i aria-hidden="true" class="fa fa-font"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-header');"><i aria-hidden="true" class="fa fa-header"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-indent');"><i aria-hidden="true" class="fa fa-indent"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-italic');"><i aria-hidden="true" class="fa fa-italic"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-link');"><i aria-hidden="true" class="fa fa-link"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-list');"><i aria-hidden="true" class="fa fa-list"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-list-alt');"><i aria-hidden="true" class="fa fa-list-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-list-ol');"><i aria-hidden="true" class="fa fa-list-ol"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-list-ul');"><i aria-hidden="true" class="fa fa-list-ul"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-outdent');"><i aria-hidden="true" class="fa fa-outdent"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paperclip');"><i aria-hidden="true" class="fa fa-paperclip"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paragraph');"><i aria-hidden="true" class="fa fa-paragraph"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paste');"><i aria-hidden="true" class="fa fa-paste"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-repeat');"><i aria-hidden="true" class="fa fa-repeat"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rotate-left');"><i aria-hidden="true" class="fa fa-rotate-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rotate-right');"><i aria-hidden="true" class="fa fa-rotate-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-save');"><i aria-hidden="true" class="fa fa-save"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-scissors');"><i aria-hidden="true" class="fa fa-scissors"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-strikethrough');"><i aria-hidden="true" class="fa fa-strikethrough"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-subscript');"><i aria-hidden="true" class="fa fa-subscript"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-superscript');"><i aria-hidden="true" class="fa fa-superscript"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-table');"><i aria-hidden="true" class="fa fa-table"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-text-height');"><i aria-hidden="true" class="fa fa-text-height"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-text-width');"><i aria-hidden="true" class="fa fa-text-width"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-th');"><i aria-hidden="true" class="fa fa-th"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-th-large');"><i aria-hidden="true" class="fa fa-th-large"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-th-list');"><i aria-hidden="true" class="fa fa-th-list"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-underline');"><i aria-hidden="true" class="fa fa-underline"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-undo');"><i aria-hidden="true" class="fa fa-undo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-unlink');"><i aria-hidden="true" class="fa fa-unlink"></i></a>
							</div>
						</div>
					</section>
					<section id="directional">
						<h5>Directional Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-double-down');"><i aria-hidden="true" class="fa fa-angle-double-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-double-left');"><i aria-hidden="true" class="fa fa-angle-double-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-double-right');"><i aria-hidden="true" class="fa fa-angle-double-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-double-up');"><i aria-hidden="true" class="fa fa-angle-double-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-down');"><i aria-hidden="true" class="fa fa-angle-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-left');"><i aria-hidden="true" class="fa fa-angle-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-right');"><i aria-hidden="true" class="fa fa-angle-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angle-up');"><i aria-hidden="true" class="fa fa-angle-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-down');"><i aria-hidden="true" class="fa fa-arrow-circle-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-left');"><i aria-hidden="true" class="fa fa-arrow-circle-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-o-down');"><i aria-hidden="true" class="fa fa-arrow-circle-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-o-left');"><i aria-hidden="true" class="fa fa-arrow-circle-o-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-o-right');"><i aria-hidden="true" class="fa fa-arrow-circle-o-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-o-up');"><i aria-hidden="true" class="fa fa-arrow-circle-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-right');"><i aria-hidden="true" class="fa fa-arrow-circle-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-circle-up');"><i aria-hidden="true" class="fa fa-arrow-circle-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-down');"><i aria-hidden="true" class="fa fa-arrow-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-left');"><i aria-hidden="true" class="fa fa-arrow-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-right');"><i aria-hidden="true" class="fa fa-arrow-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrow-up');"><i aria-hidden="true" class="fa fa-arrow-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows');"><i aria-hidden="true" class="fa fa-arrows"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-alt');"><i aria-hidden="true" class="fa fa-arrows-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-h');"><i aria-hidden="true" class="fa fa-arrows-h"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-v');"><i aria-hidden="true" class="fa fa-arrows-v"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-down');"><i aria-hidden="true" class="fa fa-caret-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-left');"><i aria-hidden="true" class="fa fa-caret-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-right');"><i aria-hidden="true" class="fa fa-caret-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-down');"><i aria-hidden="true" class="fa fa-caret-square-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-left');"><i aria-hidden="true" class="fa fa-caret-square-o-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-right');"><i aria-hidden="true" class="fa fa-caret-square-o-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-square-o-up');"><i aria-hidden="true" class="fa fa-caret-square-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-caret-up');"><i aria-hidden="true" class="fa fa-caret-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-circle-down');"><i aria-hidden="true" class="fa fa-chevron-circle-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-circle-left');"><i aria-hidden="true" class="fa fa-chevron-circle-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-circle-right');"><i aria-hidden="true" class="fa fa-chevron-circle-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-circle-up');"><i aria-hidden="true" class="fa fa-chevron-circle-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-down');"><i aria-hidden="true" class="fa fa-chevron-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-left');"><i aria-hidden="true" class="fa fa-chevron-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-right');"><i aria-hidden="true" class="fa fa-chevron-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chevron-up');"><i aria-hidden="true" class="fa fa-chevron-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-exchange');"><i aria-hidden="true" class="fa fa-exchange"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-down');"><i aria-hidden="true" class="fa fa-hand-o-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-left');"><i aria-hidden="true" class="fa fa-hand-o-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-right');"><i aria-hidden="true" class="fa fa-hand-o-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hand-o-up');"><i aria-hidden="true" class="fa fa-hand-o-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-long-arrow-down');"><i aria-hidden="true" class="fa fa-long-arrow-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-long-arrow-left');"><i aria-hidden="true" class="fa fa-long-arrow-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-long-arrow-right');"><i aria-hidden="true" class="fa fa-long-arrow-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-long-arrow-up');"><i aria-hidden="true" class="fa fa-long-arrow-up"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-down');"><i aria-hidden="true" class="fa fa-toggle-down"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-left');"><i aria-hidden="true" class="fa fa-toggle-left"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-right');"><i aria-hidden="true" class="fa fa-toggle-right"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-toggle-up');"><i aria-hidden="true" class="fa fa-toggle-up"></i></a>
							</div>
						</div>
					</section>
					<section id="video-player">
						<h5>Video Player Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-arrows-alt');"><i aria-hidden="true" class="fa fa-arrows-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-backward');"><i aria-hidden="true" class="fa fa-backward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-compress');"><i aria-hidden="true" class="fa fa-compress"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eject');"><i aria-hidden="true" class="fa fa-eject"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-expand');"><i aria-hidden="true" class="fa fa-expand"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fast-backward');"><i aria-hidden="true" class="fa fa-fast-backward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fast-forward');"><i aria-hidden="true" class="fa fa-fast-forward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-forward');"><i aria-hidden="true" class="fa fa-forward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pause');"><i aria-hidden="true" class="fa fa-pause"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pause-circle');"><i aria-hidden="true" class="fa fa-pause-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pause-circle-o');"><i aria-hidden="true" class="fa fa-pause-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-play-circle');"><i aria-hidden="true" class="fa fa-play-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-play-circle-o');"><i aria-hidden="true" class="fa fa-play-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-random');"><i aria-hidden="true" class="fa fa-random"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-step-backward');"><i aria-hidden="true" class="fa fa-step-backward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-step-forward');"><i aria-hidden="true" class="fa fa-step-forward"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stop');"><i aria-hidden="true" class="fa fa-stop"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stop-circle');"><i aria-hidden="true" class="fa fa-stop-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stop-circle-o');"><i aria-hidden="true" class="fa fa-stop-circle-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-youtube-play');"><i aria-hidden="true" class="fa fa-youtube-play"></i></a>
							</div>
						</div>
					</section>
					<section id="brand">
						<h5>Brand Icons</h5>
						<div class="row fontawesome-icon-list margin-bottom-lg">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-500px');"><i aria-hidden="true" class="fa fa-500px"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-adn');"><i aria-hidden="true" class="fa fa-adn"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-amazon');"><i aria-hidden="true" class="fa fa-amazon"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-android');"><i aria-hidden="true" class="fa fa-android"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-angellist');"><i aria-hidden="true" class="fa fa-angellist"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-apple');"><i aria-hidden="true" class="fa fa-apple"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bandcamp');"><i aria-hidden="true" class="fa fa-bandcamp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-behance');"><i aria-hidden="true" class="fa fa-behance"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-behance-square');"><i aria-hidden="true" class="fa fa-behance-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bitbucket');"><i aria-hidden="true" class="fa fa-bitbucket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bitbucket-square');"><i aria-hidden="true" class="fa fa-bitbucket-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bitcoin');"><i aria-hidden="true" class="fa fa-bitcoin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-black-tie');"><i aria-hidden="true" class="fa fa-black-tie"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bluetooth');"><i aria-hidden="true" class="fa fa-bluetooth"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-bluetooth-b');"><i aria-hidden="true" class="fa fa-bluetooth-b"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-btc');"><i aria-hidden="true" class="fa fa-btc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-buysellads');"><i aria-hidden="true" class="fa fa-buysellads"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-amex');"><i aria-hidden="true" class="fa fa-cc-amex"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-diners-club');"><i aria-hidden="true" class="fa fa-cc-diners-club"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-discover');"><i aria-hidden="true" class="fa fa-cc-discover"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-jcb');"><i aria-hidden="true" class="fa fa-cc-jcb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-mastercard');"><i aria-hidden="true" class="fa fa-cc-mastercard"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-paypal');"><i aria-hidden="true" class="fa fa-cc-paypal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-stripe');"><i aria-hidden="true" class="fa fa-cc-stripe"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-cc-visa');"><i aria-hidden="true" class="fa fa-cc-visa"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-chrome');"><i aria-hidden="true" class="fa fa-chrome"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-codepen');"><i aria-hidden="true" class="fa fa-codepen"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-codiepie');"><i aria-hidden="true" class="fa fa-codiepie"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-connectdevelop');"><i aria-hidden="true" class="fa fa-connectdevelop"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-contao');"><i aria-hidden="true" class="fa fa-contao"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-css3');"><i aria-hidden="true" class="fa fa-css3"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dashcube');"><i aria-hidden="true" class="fa fa-dashcube"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-delicious');"><i aria-hidden="true" class="fa fa-delicious"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-deviantart');"><i aria-hidden="true" class="fa fa-deviantart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-digg');"><i aria-hidden="true" class="fa fa-digg"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dribbble');"><i aria-hidden="true" class="fa fa-dribbble"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-dropbox');"><i aria-hidden="true" class="fa fa-dropbox"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-drupal');"><i aria-hidden="true" class="fa fa-drupal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-edge');"><i aria-hidden="true" class="fa fa-edge"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-eercast');"><i aria-hidden="true" class="fa fa-eercast"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-envira');"><i aria-hidden="true" class="fa fa-envira"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-etsy');"><i aria-hidden="true" class="fa fa-etsy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-expeditedssl');"><i aria-hidden="true" class="fa fa-expeditedssl"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fa');"><i aria-hidden="true" class="fa fa-fa"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-facebook');"><i aria-hidden="true" class="fa fa-facebook"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-facebook-f');"><i aria-hidden="true" class="fa fa-facebook-f"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-facebook-official');"><i aria-hidden="true" class="fa fa-facebook-official"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-facebook-square');"><i aria-hidden="true" class="fa fa-facebook-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-firefox');"><i aria-hidden="true" class="fa fa-firefox"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-first-order');"><i aria-hidden="true" class="fa fa-first-order"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-flickr');"><i aria-hidden="true" class="fa fa-flickr"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-font-awesome');"><i aria-hidden="true" class="fa fa-font-awesome"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fonticons');"><i aria-hidden="true" class="fa fa-fonticons"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-fort-awesome');"><i aria-hidden="true" class="fa fa-fort-awesome"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-forumbee');"><i aria-hidden="true" class="fa fa-forumbee"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-foursquare');"><i aria-hidden="true" class="fa fa-foursquare"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-free-code-camp');"><i aria-hidden="true" class="fa fa-free-code-camp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ge');"><i aria-hidden="true" class="fa fa-ge"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-get-pocket');"><i aria-hidden="true" class="fa fa-get-pocket"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gg');"><i aria-hidden="true" class="fa fa-gg"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gg-circle');"><i aria-hidden="true" class="fa fa-gg-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-git');"><i aria-hidden="true" class="fa fa-git"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-git-square');"><i aria-hidden="true" class="fa fa-git-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-github');"><i aria-hidden="true" class="fa fa-github"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-github-alt');"><i aria-hidden="true" class="fa fa-github-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-github-square');"><i aria-hidden="true" class="fa fa-github-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gitlab');"><i aria-hidden="true" class="fa fa-gitlab"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gittip');"><i aria-hidden="true" class="fa fa-gittip"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-glide');"><i aria-hidden="true" class="fa fa-glide"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-glide-g');"><i aria-hidden="true" class="fa fa-glide-g"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google');"><i aria-hidden="true" class="fa fa-google"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-plus');"><i aria-hidden="true" class="fa fa-google-plus"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-plus-circle');"><i aria-hidden="true" class="fa fa-google-plus-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-plus-official');"><i aria-hidden="true" class="fa fa-google-plus-official"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-plus-square');"><i aria-hidden="true" class="fa fa-google-plus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-google-wallet');"><i aria-hidden="true" class="fa fa-google-wallet"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-gratipay');"><i aria-hidden="true" class="fa fa-gratipay"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-grav');"><i aria-hidden="true" class="fa fa-grav"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hacker-news');"><i aria-hidden="true" class="fa fa-hacker-news"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-houzz');"><i aria-hidden="true" class="fa fa-houzz"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-html5');"><i aria-hidden="true" class="fa fa-html5"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-imdb');"><i aria-hidden="true" class="fa fa-imdb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-instagram');"><i aria-hidden="true" class="fa fa-instagram"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-internet-explorer');"><i aria-hidden="true" class="fa fa-internet-explorer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ioxhost');"><i aria-hidden="true" class="fa fa-ioxhost"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-joomla');"><i aria-hidden="true" class="fa fa-joomla"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-jsfiddle');"><i aria-hidden="true" class="fa fa-jsfiddle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-lastfm');"><i aria-hidden="true" class="fa fa-lastfm"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-lastfm-square');"><i aria-hidden="true" class="fa fa-lastfm-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-leanpub');"><i aria-hidden="true" class="fa fa-leanpub"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-linkedin');"><i aria-hidden="true" class="fa fa-linkedin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-linkedin-square');"><i aria-hidden="true" class="fa fa-linkedin-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-linode');"><i aria-hidden="true" class="fa fa-linode"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-linux');"><i aria-hidden="true" class="fa fa-linux"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-maxcdn');"><i aria-hidden="true" class="fa fa-maxcdn"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-meanpath');"><i aria-hidden="true" class="fa fa-meanpath"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-medium');"><i aria-hidden="true" class="fa fa-medium"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-meetup');"><i aria-hidden="true" class="fa fa-meetup"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-mixcloud');"><i aria-hidden="true" class="fa fa-mixcloud"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-modx');"><i aria-hidden="true" class="fa fa-modx"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-odnoklassniki');"><i aria-hidden="true" class="fa fa-odnoklassniki"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-odnoklassniki-square');"><i aria-hidden="true" class="fa fa-odnoklassniki-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-opencart');"><i aria-hidden="true" class="fa fa-opencart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-openid');"><i aria-hidden="true" class="fa fa-openid"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-opera');"><i aria-hidden="true" class="fa fa-opera"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-optin-monster');"><i aria-hidden="true" class="fa fa-optin-monster"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pagelines');"><i aria-hidden="true" class="fa fa-pagelines"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-paypal');"><i aria-hidden="true" class="fa fa-paypal"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pied-piper');"><i aria-hidden="true" class="fa fa-pied-piper"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pied-piper-alt');"><i aria-hidden="true" class="fa fa-pied-piper-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pied-piper-pp');"><i aria-hidden="true" class="fa fa-pied-piper-pp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href=".javascript:void();" onclick="seleccionarIcono('fa fa-pinterest');"><i aria-hidden="true" class="fa fa-pinterest"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pinterest-p');"><i aria-hidden="true" class="fa fa-pinterest-p"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-pinterest-square');"><i aria-hidden="true" class="fa fa-pinterest-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-product-hunt');"><i aria-hidden="true" class="fa fa-product-hunt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-qq');"><i aria-hidden="true" class="fa fa-qq"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-quora');"><i aria-hidden="true" class="fa fa-quora"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ra');"><i aria-hidden="true" class="fa fa-ra"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ravelry');"><i aria-hidden="true" class="fa fa-ravelry"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-rebel');"><i aria-hidden="true" class="fa fa-rebel"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reddit');"><i aria-hidden="true" class="fa fa-reddit"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reddit-alien');"><i aria-hidden="true" class="fa fa-reddit-alien"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-reddit-square');"><i aria-hidden="true" class="fa fa-reddit-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-renren');"><i aria-hidden="true" class="fa fa-renren"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-resistance');"><i aria-hidden="true" class="fa fa-resistance"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-safari');"><i aria-hidden="true" class="fa fa-safari"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-scribd');"><i aria-hidden="true" class="fa fa-scribd"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-sellsy');"><i aria-hidden="true" class="fa fa-sellsy"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-alt');"><i aria-hidden="true" class="fa fa-share-alt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-share-alt-square');"><i aria-hidden="true" class="fa fa-share-alt-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-shirtsinbulk');"><i aria-hidden="true" class="fa fa-shirtsinbulk"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-simplybuilt');"><i aria-hidden="true" class="fa fa-simplybuilt"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-skyatlas');"><i aria-hidden="true" class="fa fa-skyatlas"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-skype');"><i aria-hidden="true" class="fa fa-skype"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-slack');"><i aria-hidden="true" class="fa fa-slack"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-slideshare');"><i aria-hidden="true" class="fa fa-slideshare"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-snapchat');"><i aria-hidden="true" class="fa fa-snapchat"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-snapchat-ghost');"><i aria-hidden="true" class="fa fa-snapchat-ghost"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-snapchat-square');"><i aria-hidden="true" class="fa fa-snapchat-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-soundcloud');"><i aria-hidden="true" class="fa fa-soundcloud"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-spotify');"><i aria-hidden="true" class="fa fa-spotify"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stack-exchange');"><i aria-hidden="true" class="fa fa-stack-exchange"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stack-overflow');"><i aria-hidden="true" class="fa fa-stack-overflow"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-steam');"><i aria-hidden="true" class="fa fa-steam"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-steam-square');"><i aria-hidden="true" class="fa fa-steam-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stumbleupon');"><i aria-hidden="true" class="fa fa-stumbleupon"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href=".javascript:void();" onclick="seleccionarIcono('fa fa-stumbleupon-circle');"><i aria-hidden="true" class="fa fa-stumbleupon-circle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-superpowers');"><i aria-hidden="true" class="fa fa-superpowers"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-telegram');"><i aria-hidden="true" class="fa fa-telegram"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tencent-weibo');"><i aria-hidden="true" class="fa fa-tencent-weibo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-themeisle');"><i aria-hidden="true" class="fa fa-themeisle"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-trello');"><i aria-hidden="true" class="fa fa-trello"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tripadvisor');"><i aria-hidden="true" class="fa fa-tripadvisor"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tumblr');"><i aria-hidden="true" class="fa fa-tumblr"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-tumblr-square');"><i aria-hidden="true" class="fa fa-tumblr-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-twitch');"><i aria-hidden="true" class="fa fa-twitch"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-twitter');"><i aria-hidden="true" class="fa fa-twitter"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-twitter-square');"><i aria-hidden="true" class="fa fa-twitter-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-usb');"><i aria-hidden="true" class="fa fa-usb"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-viacoin');"><i aria-hidden="true" class="fa fa-viacoin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-viadeo');"><i aria-hidden="true" class="fa fa-viadeo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-viadeo-square');"><i aria-hidden="true" class="fa fa-viadeo-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vimeo');"><i aria-hidden="true" class="fa fa-vimeo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vimeo-square');"><i aria-hidden="true" class="fa fa-vimeo-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vine');"><i aria-hidden="true" class="fa fa-vine"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-vk');"><i aria-hidden="true" class="fa fa-vk"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wechat');"><i aria-hidden="true" class="fa fa-wechat"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-weibo');"><i aria-hidden="true" class="fa fa-weibo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-weixin');"><i aria-hidden="true" class="fa fa-weixin"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-whatsapp');"><i aria-hidden="true" class="fa fa-whatsapp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wikipedia-w');"><i aria-hidden="true" class="fa fa-wikipedia-w"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-windows');"><i aria-hidden="true" class="fa fa-windows"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wordpress');"><i aria-hidden="true" class="fa fa-wordpress"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wpbeginner');"><i aria-hidden="true" class="fa fa-wpbeginner"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wpexplorer');"><i aria-hidden="true" class="fa fa-wpexplorer"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wpforms');"><i aria-hidden="true" class="fa fa-wpforms"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-xing');"><i aria-hidden="true" class="fa fa-xing"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-xing-square');"><i aria-hidden="true" class="fa fa-xing-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-y-combinator');"><i aria-hidden="true" class="fa fa-y-combinator"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-y-combinator-square');"><i aria-hidden="true" class="fa fa-y-combinator-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yahoo');"><i aria-hidden="true" class="fa fa-yahoo"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yc');"><i aria-hidden="true" class="fa fa-yc"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yc-square');"><i aria-hidden="true" class="fa fa-yc-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yelp');"><i aria-hidden="true" class="fa fa-yelp"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-yoast');"><i aria-hidden="true" class="fa fa-yoast"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-youtube');"><i aria-hidden="true" class="fa fa-youtube"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-youtube-play');"><i aria-hidden="true" class="fa fa-youtube-play"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-youtube-square');"><i aria-hidden="true" class="fa fa-youtube-square"></i></a>
							</div>
						</div>
					</section>
					<section id="medical">
						<h5>Medical Icons</h5>
						<div class="row fontawesome-icon-list">
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-ambulance');"><i aria-hidden="true" class="fa fa-ambulance"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-h-square');"><i aria-hidden="true" class="fa fa-h-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heart');"><i aria-hidden="true" class="fa fa-heart"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heart-o');"><i aria-hidden="true" class="fa fa-heart-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-heartbeat');"><i aria-hidden="true" class="fa fa-heartbeat"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-hospital-o');"><i aria-hidden="true" class="fa fa-hospital-o"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-medkit');"><i aria-hidden="true" class="fa fa-medkit"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-plus-square');"><i aria-hidden="true" class="fa fa-plus-square"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-stethoscope');"><i aria-hidden="true" class="fa fa-stethoscope"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-user-md');"><i aria-hidden="true" class="fa fa-user-md"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair');"><i aria-hidden="true" class="fa fa-wheelchair"></i></a>
							</div>
							<div class="fa-hover col-sm-2 col-md-1">
								<a href="javascript:void();" onclick="seleccionarIcono('fa fa-wheelchair-alt');"><i aria-hidden="true" class="fa fa-wheelchair-alt"></i></a>
							</div>
						</div>
					</section>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
			</div>
		</div>
	</div>
</div>
<!--Icono Modal -->