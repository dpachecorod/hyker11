<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/tipos-usuarios/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetTiposUsuario = ListView::begin([
    'dataProvider' => $tiposUsuariosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_tipo_usuario',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Tipo de usuario {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Listado';

$this->params['breadcrumbs'][] = 'Tipos de usuario';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'tipos-usuarios/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][12])){
	$this->params['opciones'][] = 'Nuevo tipo de usuario';

	$this->params['ruta_opciones'][] = 'tipos-usuarios/nuevo';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo';
// }

?>
<div class="row">
	<div class="col-lg-12 text-right">
	    <?= $widgetTiposUsuario->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col"><i class="fa fa-user"></i> <span>Nombre</span></th>
					<th scope="col"><i class="fa fa-lock"></i> <span>Relación de permisos</span></th>
					<th scope="col"></th>
				</tr>
			</thead>
			<tbody>
				<?= $widgetTiposUsuario->renderItems(); ?>
			</tbody>
		</table>
	</div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar tipo de usuario</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar al tipo de usuario <b id="contenedor_tipo_usuario"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['tipos-usuarios/eliminar', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
