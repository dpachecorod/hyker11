<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/competencias/competencia.css');

$this->registerJsFile('@web/js/competencias/competencia.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area_competencia',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Competidores';

$this->params['breadcrumbs'][] = 'Competencias centrales';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'competencias/instrucciones';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="row">
	<div class="col-md-12">
		<div style="display:inline-block;width:100%;">
			<ul class="timeline timeline-horizontal">
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/clientes']) ?>"><div class="timeline-badge">CLIENTES</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/empresa']) ?>"><div class="timeline-badge">TU EMPRESA</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/competencia']) ?>"><div class="timeline-badge seleccionada">COMPETENCIA</div></a>
				</li>
				<li class="timeline-item">
					<a href="<?= Url::to(['competencias/resumen']) ?>"><div class="timeline-badge">RESULTADOS</div></a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-header border_card_canvas">
   		<div class="card-title text-justify mb-0">
   			Como esta atendiendo tus competidores cada una de las PQRS, marque del 1 al 5, siendo 1 la calificación más baja y 5 la más alta.
		</div>
 	</div>
	<div class="card-body pt-0">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="col-md-12">
					<?= $widgetAreas->renderItems(); ?>
				</div>
			</div>

			<div class="form-group row mt-4">
				<div class="col-lg-12 text-right">
					<a href="<?= Url::to(['competencias/empresa']) ?>" class="btn btn-primary waves-effect waves-light btnNext"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>

					<button type="submit" class="btn btn-success" name="guardar">Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>
