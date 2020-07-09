<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/plantilla_2/plugins/morris/css/morris.css');
$this->registerCssFile('@web/css/competencias/grafica.css');

$this->registerJsFile('@web/plantilla_2/plugins/raphael/raphael-min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/morris/js/morris.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/competencias/grafica.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->title = 'Gráfica';

$this->params['breadcrumbs'][] = 'Competencias centrales';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'competencias/instrucciones';
$this->params['ruta_breadcrumbs'][] = '';

$this->params['opciones'][] = 'Resúmen';

$this->params['ruta_opciones'][] = 'competencias/resumen';
$this->params['id_opciones'][] = '';

$this->params['icono_opciones'][] = 'fa fa-file-text-o';

?>
<div class="row">
	<div class="col-md-12">
		<div style="display:inline-block;width:100%;">
			<ul class="timeline timeline-horizontal">
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/clientes']) ?>" <?= $tipo_usuario == 1 ? '' : 'class = "disabled"' ?>><div class="timeline-badge">CLIENTES</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/empresa']) ?>" <?= $tipo_usuario == 1 ? '' : 'class = "disabled"' ?>><div class="timeline-badge">TU EMPRESA</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/competencia']) ?>" <?= $tipo_usuario == 1 ? '' : 'class = "disabled"' ?>><div class="timeline-badge">COMPETENCIA</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/resumen']) ?>" <?= $tipo_usuario == 1 ? '' : 'class = "disabled"' ?>><div class="timeline-badge seleccionada">RESULTADOS</div></a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div class="row text-center" id="legend"></div>
		<div class="row mt-4">
			<div class="col-md-12">
				<div id="line-chart"></div>
			</div>
		</div>

		<div class="form-group row mt-4">
			<div class="col-lg-6 text-left">
				<a href="<?= Url::to(['competencias/resumen']) ?>" class="btn btn-primary waves-effect waves-light btnNext"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
			</div>
			<div class="col-lg-6 text-right">
				<form action="sig-seccion" method="post">
					<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-comp" <?= $bandera == 4 ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
				</form>
			</div>
		</div>
	</div>
</div>
