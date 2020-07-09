<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\DiagnosticosEmpresariales;
use common\models\SlidesInicio;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/diagnostico/reporte_general.css');

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/diagnostico/reporte_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetSecciones = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_indicador_general',
    'viewParams' => [
        'id_diagnostico' => $diagnostico->id
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetSeccionesCuestionario = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_seccion_gen_reporte',
    'viewParams' => [
        'id_diagnostico' => $diagnostico->id
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

// $this->title = 'Reporte general';
//
// $this->params['breadcrumbs'][] = 'Resultados';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'resultados/reporte-general';
// $this->params['ruta_breadcrumbs'][] = '';

$imagenes_logo = new SlidesInicio();

$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
$diagnostico2 = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' and id_usuario = '.\Yii::$app->user->getIdentity()->id.' and eliminado = 0')->one();

setlocale(LC_TIME,"es_MX.UTF-8");

?>
<input type="hidden" id="diag2" value="<?= $diagnostico2->id ?>">

<div class="row main_row">
  <div class="col-lg-12">
    <div id="prueba2">
        <div class="invoice-box">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td class="title text-left">
                        <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                    </td>
                    <td class="text-center texto-superior">
                        <b>Diagnóstico empresarial</b><br>
                        <p class="subtitulo_tipo mb-0">Reporte general</p>
                        <p class="nombre_empresa mb-0"><?= \Yii::$app->user->getIdentity()->obtenerCliente()->nombre ?></p>
                        <table class="fechas_encabezado">
                            <tr>
                                <td class="text-left"><?= \Yii::$app->user->getIdentity()->obtenerCliente()->obtenerFechasPlaneacion() ?></td>
                                <td class="text-right"><?= strftime("%d de %B del %Y", strtotime(date('Y-m-d'))) ?></td>
                            </tr>
                        </table>
                    </td>
                    <td class="title text-right">
                        <img id="segundo_logo" src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                    </td>
                </tr>
            </table>

            <div class="card-header bg-warning">Perfil y resúmen</div>
            <div class="profile-card-2">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card-body">
                            <a href="javascript:void(0)" class="titulos_enlaces"><i class="zmdi zmdi-balance"></i> <span><?= $usuario->obtenerCliente()->nombre ?></span></a><br>
                            <a href="javascript:void(0)" class="titulos_enlaces"><i class="zmdi zmdi-account"></i> <span><?= $usuario->nombre.' '.$usuario->apellido ?></span></a>
                            <input type="hidden" id="id_diagnostico" value="<?= $diagnostico->id ?>">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card-body border-top border-light">
                            <div class="media align-items-center">
                                <div class="w_chart easy-dash-chart" data-percent="<?= $diagnostico->obtenerPorcentajeGlobal() ?>">
                                   <span class="w_percent"></span>
                                </div>
                                <div class="media-body ml-3">
                                    <h6 class="mb-0">Indicador global</h6>
                                    <small class="mb-0">% <?= $diagnostico->obtenerPorcentajeGlobal() ?> de todas las secciones</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body border-top border-light pt-0 row">
                    <?= $widgetSecciones->renderItems() ?>
                </div>


                <div class="card-header bg-warning mt-2 mb-0">Gráfica</div>
                <div class="card-body mb-2" id="contenedor_grafica">
                    <canvas id="polarChart"></canvas>
                </div>
            </div>

            <div class="html2pdf__page-break"></div>
            <table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_1">
                <tr>
                    <td class="title text-left p-0">
                        <img src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="max-height:50px;">
                    </td>
                    <td class="title text-right p-0">
                        <img src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                    </td>
                </tr>
            </table>

            <div id="header_cuestionario" class="card-header bg-warning">Cuestionario</div>

            <?= $widgetSeccionesCuestionario->renderItems() ?>
        </div>
    </div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['diagnostico/general']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
