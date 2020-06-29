<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/analisis/perspectivas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetPerspectivas = ListView::begin([
    'dataProvider' => $perspectivasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_perspectiva',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Perspectiva {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Perspectivas';

$this->params['breadcrumbs'][] = 'Análisis del entorno';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'analisis/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nueva perspectiva';

	$this->params['ruta_opciones'][] = 'analisis/nueva-perspectiva';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nueva-perspectiva';
// }

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetPerspectivas->renderPager() ?>
	</div>
</div>

<div class="card">
	<table class="table table-hover">
		<thead>
			<tr>
				<th scope="col" class="white_space_unset"><i class="fa fa-user"></i> <span>Nombre</span> </th>
				<th scope="col" class="white_space_unset"></th>
			</tr>
		</thead>
		<tbody>
			<?= $widgetPerspectivas->renderItems(); ?>
		</tbody>
	</table>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar perspectiva</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar la perspectiva <b id="contenedor_perspectiva"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['analisis/eliminar-perspectiva', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
