<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla/plugins/ckeditor/ckeditor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/pagina/aprende.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetTemas = ListView::begin([
    'dataProvider' => $temasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_tema',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Temas {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Temas';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nuevo tema';

	$this->params['ruta_opciones'][] = 'pagina/nuevo-tema';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo-tema';
// }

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

				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label"><i class="fa fa-file-text-o"></i> <span>Descripción introductoria</span></label>
					<textarea id="descripcion" name="descripcion"><?= $web_hiker->descripcion ?></textarea>
				</div>

				<div class="form-group text-right col-lg-12">
          <?php if(isset($session['permisos'][134])){ ?>
						      <button type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>


<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetTemas->renderPager() ?>
	</div>
</div>

<div class="card">
	<table class="table table-hover">
		<thead>
			<tr>
				<th scope="col" class="white_space_unset">Imagen previa</th>
				<th scope="col" class="white_space_unset">Nombre</th>
				<th scope="col" class="white_space_unset">Previa</th>
				<th scope="col" class="white_space_unset"></th>
			</tr>
		</thead>
		<tbody>
			<?= $widgetTemas->renderItems(); ?>
		</tbody>
	</table>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar tema</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el tema <b id="contenedor_tema"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['pagina/eliminar-tema', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
