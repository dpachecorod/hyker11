<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/usuarios-clientes/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetClientes = ListView::begin([
    'dataProvider' => $clientesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_usuario_cliente',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Cliente {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Usuarios';

$this->params['breadcrumbs'][] = 'Clientes';
$this->params['breadcrumbs'][] = $cliente->nombre;
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'clientes/index';
$this->params['ruta_breadcrumbs'][] = 'clientes/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nuevo usuario';

	$this->params['ruta_opciones'][] = 'usuarios-clientes/nuevo?id='.$cliente->id;

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo';
// }

?>
<div class="row">
	<div class="col-lg-12">
	    <?= $widgetClientes->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col">Nombre</th>
					<th scope="col">Tipo de usuario</th>
					<th scope="col">Correo</th>
					<th scope="col"></th>
				</tr>
			</thead>
			<tbody>
				<?= $widgetClientes->renderItems(); ?>
			</tbody>
		</table>
	</div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar usuario</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar al usuario <b id="contenedor_usuario_cliente"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['usuarios-clientes/eliminar', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
