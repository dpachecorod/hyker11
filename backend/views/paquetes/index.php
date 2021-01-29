<?php

/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\widgets\ListView;

use yii\data\ActiveDataProvider;
use common\models\Paquetes;
$session = Yii::$app->session;

$this->registerJsFile('@web/js/paquetes/delete.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$widgetPaquetes = ListView::begin([
    'dataProvider' => $paquetesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_paquetes',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Paquete {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$this->title = 'Listado';

$this->params['breadcrumbs'][] = 'Paquetes';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'paquetes/index';
$this->params['ruta_breadcrumbs'][] = '';

$this->params['opciones'][] = 'Nuevo paquete';

$this->params['ruta_opciones'][] = 'paquetes/nuevo';

$this->params['icono_opciones'][] = 'fa fa-plus';

$this->params['data-accion'][] = 'index';

?>
<div class="row">
<div class="col-lg-12 text-right">
	<?= $widgetPaquetes->renderPager() ?>
</div>
</div>


<div class="row">
	<div class="col-lg-12 text-right">
	</div>
</div>
<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col"><i class="fa fa-building"></i> <span>Nombre</span> </th>
					<th scope="col"><i class="fa fa-user"></i> <span>Precio</span> </th>
					<th scope="col"><i class="fa fa-user"></i> <span>Numero de Usuarios</span> </th>
					<th scope="col"><i class="fa fa-user"></i> <span>Prueba Gratis</span> </th>
					<th scope="col"></th>
				</tr>
			</thead>
			<tbody>
				<?= $widgetPaquetes->renderItems(); ?>
			</tbody>
		</table>
	</div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar paquete</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar al paquete <b id="contenedor_paquete"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?=Url::to(['paquetes/eliminar', 'id' => 0])?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
