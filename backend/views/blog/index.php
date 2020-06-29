<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/blog/index.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetArticulos = ListView::begin([
    'dataProvider' => $articulosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_articulo',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Artículo {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Artículos';

$this->params['breadcrumbs'][] = 'Blog';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'blog/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nuevo artículo';

	$this->params['ruta_opciones'][] = 'blog/nuevo';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo';
// }

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetArticulos->renderPager() ?>
	</div>
</div>

<div class="card">
	<table class="table table-hover">
		<thead>
			<tr>
				<th scope="col" class="white_space_unset"><i class="fa fa-user"></i> <span>Nombre</span></th>
				<th scope="col" class="white_space_unset"><i class="fa fa-list"></i> <span>Fecha</span></th>
				<th scope="col" class="white_space_unset"></th>
			</tr>
		</thead>
		<tbody>
			<?= $widgetArticulos->renderItems(); ?>
		</tbody>
	</table>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar artículo</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el artículo <b id="contenedor_articulo"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['blog/eliminar', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
