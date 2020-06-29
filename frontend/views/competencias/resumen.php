<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/competencias/resumen.css');

$this->registerJsFile('@web/js/competencias/resumen.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area_resultado',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Resúmen';
//
// $this->params['breadcrumbs'][] = 'Competencias centrales';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'competencias/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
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
					<a href="<?= Url::to(['competencias/resumen']) ?>"><div class="timeline-badge seleccionada">RESULTADOS</div></a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-body border_card_canvas">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="col-md-12 pl-4 pr-5">
					<?= $widgetAreas->renderItems(); ?>
				</div>
			</div>

			<div class="form-group mt-4">
				<label class="col-form-label form-control-label">¿Cuál es tu promesa de marca?</label>
				<textarea class="form-control" name="promesa" rows="3" <?= $tipo_usuario == 1 ? '' : 'disabled'?>><?= $promesa->promesa ?></textarea>
			</div>

			<div class="form-group row mt-4">
				<div class="col-lg-6 text-left">
          <?php
          if ($tipo_usuario == 1) { ?>
  					<a href="<?= Url::to(['competencias/competencia']) ?>" class="btn btn-primary waves-effect waves-light btnNext"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>

  					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
          <?php
          } ?>
				</div>
		    <?php ActiveForm::end(); ?>
        <div class="col-lg-6 text-right">
          <form action="sig-seccion" method="post">
            <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-comp" <?= $bandera == 4 ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
          </form>
        </div>
      </div>
	</div>
</div>
