<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;
use common\models\DiagnosticosEmpresariales;

$session = Yii::$app->session;

$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/diagnostico/resultado.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/diagnostico/resultado.css');

$widgetSecciones = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_indicador_seccion',
    'viewParams' => [
        'id_diagnostico' => $diagnostico->id
    ],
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
<input id="sesion" type="hidden" value="<?= $session['tipo'] ?>">
<input id="id_diagnostico" type="hidden" value="<?= $diagnostico->id ?>">


<div class="row main_row">
    <div class="col-lg-4">
        <div class="card profile-card-2">
            <div class="card-body">
                <h5 class="card-title">Perfil y resúmen</h5>
                <a href="javascript:void();"><i class="zmdi zmdi-balance"></i> <span><?= $usuario->obtenerCliente()->nombre ?></span></a><br>
                <a href="javascript:void();"><i class="zmdi zmdi-account"></i> <span><?= $usuario->nombre.' '.$usuario->apellido ?></span></a>
                <input type="hidden" id="id_diagnostico" value="<?= $diagnostico->id ?>">
            </div>

            <div class="card-body border-top border-light pt-0">
                <?= $widgetSecciones->renderItems() ?>
            </div>
            <div class="card-body border-top border-light pt-0">
                <div class="media align-items-center">
                    <div class="w_chart easy-dash-chart" data-percent="<?= $porcentaje_total ?>">
                       <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Indicador global</h6>
                        <small class="mb-0">% <?= $porcentaje_total ?> de todas las secciones</small>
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
            <div class="card-body">
                <canvas id="polarChart"></canvas>
            </div>
        </div>
        <div class="btn-group float-sm-left">
          <a class="btn btn-primary" href='/diagnostico/cuestionario?id=<?= $diagnostico->id ?>'><i class="fa fa-arrow-left mr-1"></i>Volver</a>
        </div>
        <div class="btn-group float-sm-right">
          <form action="sig-seccion" method="post">
            <button type="submit" class="btn btn-success btn_diagn" name="sig-seccion-diagn" <?= ($total_preguntas - $total_respuestas) <= 0 ? 'enabled' : 'disabled' ?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
          </form>
        </div>
    </div>
</div>
