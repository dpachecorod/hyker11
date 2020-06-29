<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/pagina/nosotros.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Nosotros';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = '';

?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-sticky-note-o"></i> <span>Nombre de la sección</span></label>
					<input type="text" class="form-control" id="nombre_seccion" name="nombre_seccion" value="<?= $web_hiker->nombre ?>">
				</div>

				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-sticky-note"></i> <span>Título de la sección</span></label>
					<textarea id="titulo_seccion" name="titulo_seccion"><?= $web_hiker->titulo ?></textarea>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-file-text-o"></i> <span>Descripción</span></label>
					<textarea id="descripcion" name="descripcion"><?= $nosotros->descripcion ?></textarea>
				</div>

				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-file-text"></i> <span>Puntos</span></label>
					<textarea id="puntos" name="puntos"><?= $nosotros->puntos ?></textarea>
				</div>

				<div class="form-group text-right col-lg-12">
					<?php if(isset($session['permisos'][136])){ ?>
							<button type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
