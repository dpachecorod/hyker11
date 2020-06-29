<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/canvas-futuro/areas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile("@web/css/canvasFuturo/areas.css");

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Areas';

$this->params['breadcrumbs'][] = 'Canvas futuro';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetAreas->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset"><i class="fa fa-user"></i> <span>Nombre</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-list"></i> <span>Explicación</span></th>
  				<th scope="col" class="white_space_unset cf"><i class="fa fa-columns"></i> <span>Canvas futuro</span></th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetAreas->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar área</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el área <b id="contenedor_area"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['canvas-futuro/eliminar-area', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
