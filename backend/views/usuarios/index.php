<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/usuarios/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
// $this->registerCssFile("//netdna.bootstrapcdn.com/twitter-bootstrap/2.3.2/css/bootstrap-combined.no-icons.min.css");
// $this->registerCssFile("//netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css");

$widgetUsuarios = ListView::begin([
    'dataProvider' => $usuariosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_usuario',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Usuario {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Listado';

$this->params['breadcrumbs'][] = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'usuarios/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][3])){
	$this->params['opciones'][] = 'Nuevo usuario';

	$this->params['ruta_opciones'][] = 'usuarios/nuevo';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo';
// }

?>
<div class="row">
	<div class="col-lg-12">
	    <?= $widgetUsuarios->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col"><i class="fa fa-user"></i> <span>Nombre</span> </th>
					<th scope="col"><i class="fa fa-users"></i> <span>Tipo de usuario</span> </th>
					<th scope="col"><i class="fa fa-envelope"></i> <span>Correo</span> </th>
					<th scope="col"><i class="fa fa-clock-o"></i> <span>Miembro desde</span> </th>
          <th scope="col"></th>
				</tr>
			</thead>
			<tbody>
				<?= $widgetUsuarios->renderItems(); ?>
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
				<p>¿Estas seguro de eliminar al usuario <b id="contenedor_usuario"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['usuarios/eliminar', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
