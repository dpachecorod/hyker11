<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/diagnostico/secciones.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetSecciones = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_seccion',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Secciones';

$this->params['breadcrumbs'][] = 'Diagnóstico empresarial';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'diagnostico/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nueva seccion';

	$this->params['ruta_opciones'][] = 'diagnostico/nueva-seccion';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nueva-seccion';
// }
?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetSecciones->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th scope="col"><i class="fa fa-list-ol"></i> <span>Orden</span></th>
					<th scope="col"><i class="fa fa-user"></i> <span>Nombre</span></th>
					<th scope="col"><i class="fa fa-hashtag"></i> <span>Preguntas</span></th>
					<th scope="col"></th>
				</tr>
			</thead>
			<tbody>
				<?= $widgetSecciones->renderItems(); ?>
			</tbody>
		</table>
	</div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar sección</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar la sección <b id="contenedor_seccion"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['diagnostico/eliminar-seccion', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
