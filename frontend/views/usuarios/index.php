<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/usuarios/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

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

if($session['tipo'] == '1' && $currentUsers < $maxUsers ){
	$this->params['opciones'][] = 'Nuevo usuario';

	$this->params['ruta_opciones'][] = 'usuarios/nuevo';
	$this->params['id_opciones'][] = '';

	$this->params['icono_opciones'][] = 'fa fa-plus';
}
?>
<div class="row">
	<div class="col-lg-12 text-right">
	    <?= $widgetUsuarios->renderPager() ?>
	</div>
</div>
<p>Usuarios actuales <?php echo $currentUsers;?>/<?php echo $maxUsers?></p>

<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col">Nombre</th>
					<th scope="col">Tipo de usuario</th>
					<th scope="col">Correo</th>
					<th scope="col">Miembro desde</th>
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