<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/pagina/sistemas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetCaracteristicas = ListView::begin([
    'dataProvider' => $caracteristicasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_caracteristica',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Caracteristica {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetPaquetes = ListView::begin([
    'dataProvider' => $paquetesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_paquete',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Paquete {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Sistemas';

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
          <textarea class="form-control" id="titulo_seccion" name="titulo_seccion"><?= $web_hiker->titulo ?></textarea>
				</div>
			</div>

			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-file-text-o"></i> <span>Descripción</span></label>
					<textarea class="form-control" id="descripcion" name="descripcion"><?= $sistemas->descripcion ?></textarea>
				</div>

				<div class="form-group text-right col-lg-12">
          <?php if(isset($session['permisos'][139])){ ?>
						      <button type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>

<div class="row">
	<div class="col-lg-12 text-right mb-3">
		<div class="btn-group float-sm-right">
			<a href="<?= Url::to(['pagina/nueva-caracteristica']) ?>" data-accion="nueva-caracteristica" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nueva caracteristica</a>
		</div>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset">Carateristica a comparar</th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetCaracteristicas->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<div class="row">
	<div class="col-lg-12 text-right mb-3">
		<div class="btn-group float-sm-right">
			<a href="<?= Url::to(['pagina/nuevo-paquete']) ?>" data-accion="nuevo-paquete" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nuevo paquete</a>
		</div>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset">Nombre del paquete</th>
  				<th scope="col" class="white_space_unset"># de aciertos</th>
  				<th scope="col" class="white_space_unset"># de faltas</th>
  				<th scope="col" class="white_space_unset">Color</th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetPaquetes->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminarCaracteristica">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar caracteristica</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar la caracteristica <b id="contenedor_caracteristica"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar_caracteristica" href="<?= Url::to(['pagina/eliminar-caracteristica', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminarPaquete">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar paquete</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el paquete <b id="contenedor_paquete"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar_paquete" href="<?= Url::to(['pagina/eliminar-paquete', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
