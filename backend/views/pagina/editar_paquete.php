<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/pagina/editar_paquete.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar paquete';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = 'Sistemas';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = 'pagina/sistemas';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $paquete->nombre ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Color</label>
					<input class="form-control" type="text" name="color" value="<?= $paquete->color ?>">
				</div>
			</div>

			<div class="row">
				<?php foreach ($caracteristicas_disponibles as $caracteristica) { ?>
					<div class="form-group col-lg-6">
						<div class="icheck-material-primary">
							<input type="checkbox" id="caracteristica_<?= $caracteristica->id ?>" name="caracteristicas[]" value="<?= $caracteristica->id ?>"<?= $caracteristica->estaChecada($paquete->id) ? ' checked' : '' ?>/>
							<label for="caracteristica_<?= $caracteristica->id ?>"><?= $caracteristica->nombre ?></label>
						</div>
					</div>
				<?php } ?>
			</div>

			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>
