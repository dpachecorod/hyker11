<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/diagnostico/general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/diagnostico/general.css');

$widgetSecciones = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_indicador_general',
    'itemOptions' => [
        'tag' => false
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

// $this->title = 'Resultados';
//
// $this->params['breadcrumbs'][] = 'Diagnóstico empresarial';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'diagnostico/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';


?>

<input type="hidden" id="t_c" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">
<input type="hidden" id="id_diagnostico" value="<?= $diagnostico->id ?>">

<div class="row main_row">
    <div class="col-lg-4">
        <div class="card profile-card-2">
            <div class="card-body">
                <h5 class="card-title">Perfil y resúmen</h5>
                <a href="javascript:void();"><i class="zmdi zmdi-balance"></i> <span><?= $nombre_cliente ?></span></a><br>

                <select id="select_usuarios" class="form-control mt-3">
                    <option value="0">Resúmen general</option>
                    <?php foreach ($usuarios as $usuario) { ?>
                        <option value="<?= $usuario->id ?>"><?= $usuario->nombre.' '.$usuario->apellido ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="card-body border-top border-light pt-0">
                <?= $widgetSecciones->renderItems() ?>
            </div>
            <div class="card-body border-top border-light pt-0">
                <div class="media align-items-center">
                    <div id="mini_grafica" class="w_chart easy-dash-chart" data-percent="<?= $porcentaje_total ?>">
                       <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Indicador global</h6>
                        <small id="descriptor_mini_grafica" class="mb-0">% <?= $porcentaje_total ?> de todas las secciones</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Gráfica</h5>
            </div>
            <div id="contenedor_canvas" class="card-body">
                <canvas id="polarChart"></canvas>
            </div>
        </div>

        <div class="btn-group float-sm-right">
          <form action="sig-seccion" method="post">
            <button type="submit" class="btn btn-primary btn_diagn" name="sig-seccion-diagn" <?= ($total_preguntas - $total_respuestas) <= 0 ? 'enabled' : 'disabled' ?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
          </form>
        </div>
    </div>
</div>
