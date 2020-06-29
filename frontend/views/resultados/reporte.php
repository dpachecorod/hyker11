<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\AreasMotor;
use common\models\IndicadoresMotor;
use common\models\RespuestasIndicadoresAreas;
use common\models\RespuestasCanvasFuturo;
use common\models\PerspectivasAnalisis;
use common\models\ResultadosIniciativas;
use common\models\RespuestasObjetivos;

use common\models\SlidesInicio;
use common\models\DiagnosticosEmpresariales;

$this->registerCssFile('@web/css/resultados/reporte.css');

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/raphael/raphael-min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/morris/js/morris.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/plantilla_2/plugins/morris/css/morris.css');

$this->registerJsFile('@web/js/resultados/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery2.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery4.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery-ui-1.10.4.custom.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


//**** WIDGETS DIAGNÓSTICO ****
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

$widgetSeccionesCuestionario = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_seccion_reporte',
    'viewParams' => [
        'id_diagnostico' => $diagnostico->id
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

//**** WIDGETS ANÁLISIS ****
$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'itemView' => '_reporte_respuesta_analisis',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't1 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas2 = ListView::begin([
    'dataProvider' => $respuestas2DataProvider,
    'itemView' => '_reporte_respuesta_analisis',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't2 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas3 = ListView::begin([
    'dataProvider' => $respuestas3DataProvider,
    'itemView' => '_reporte_respuesta_analisis',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't3 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas4 = ListView::begin([
    'dataProvider' => $respuestas4DataProvider,
    'itemView' => '_reporte_respuesta_analisis',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't4 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


//**** WIDGETS FODA ****
$widgetRespFoda1 = ListView::begin([
    'dataProvider' => $respFoda1DataProvider,
    'itemView' => '_reporte_resp_foda',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f1 row mx-0 my-1 fila_respuesta_f',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespFoda2 = ListView::begin([
    'dataProvider' => $respFoda2DataProvider,
    'itemView' => '_reporte_resp_foda',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f2 row mx-0 my-1 fila_respuesta_f',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespFoda3 = ListView::begin([
    'dataProvider' => $respFoda3DataProvider,
    'itemView' => '_reporte_resp_foda',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f3 row mx-0 my-1 fila_respuesta_f',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespFoda4 = ListView::begin([
    'dataProvider' => $respFoda4DataProvider,
    'itemView' => '_reporte_resp_foda',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f4 row mx-0 my-1 fila_respuesta_f',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

//**** WIDGETS COMPETENCIAS ****
$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_reporte_compet',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$cont = 0;

$imagenes_logo = new SlidesInicio();

$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
$diagnostico2 = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' and id_usuario = '.\Yii::$app->user->getIdentity()->id.' and eliminado = 0')->one();

$meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

$total_meses_posibles = 0;
$meses_grave = 0;
$meses_normal = 0;
$meses_excelente = 0;

foreach ($objetivos as $objetivo) {
    $total_meses_posibles += $objetivo->duracion;
    foreach ($planeacion_meses as $planeacion_mes) {

        if(!$objetivo->obtenerAplica($planeacion_mes->id)){
            $total_meses_posibles--;
        }else{
            if($objetivo->obtenerStatusValor($planeacion_mes->id) != ''){
                if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'grave'){
                    $meses_grave++;
                }

                if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'normal'){
                    $meses_normal++;
                }

                if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'bueno'){
                    $meses_excelente++;
                }
            }
        }

    }
}

$general_graves = 0;
$general_normales = 0;
$general_excelentes = 0;
$general_totales = 0;

setlocale(LC_TIME,"es_MX.UTF-8");

?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
  <div class="col-lg-12">

    <div id="prueba1">
        <div class="invoice-box">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td class="title text-left">
                        <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                    </td>
                    <td class="text-center texto-superior">
                        <b>Diagnóstico empresarial</b><br>
                        <p class="subtitulo_tipo mb-0">Reporte personal</p>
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
                              <input type="hidden" id="porcentaje_p" value="<?= $diagnostico->obtenerPorcentajePersonal() ?>">
                              <div class="w_chart easy-dash-chart" data-percent="<?= $diagnostico->obtenerPorcentajePersonal() ?>">
                                 <span class="w_percent"></span>
                              </div>
                              <div class="media-body ml-3">
                                  <h6 class="mb-0">Indicador global</h6>
                                  <small class="mb-0">% <?= $diagnostico->obtenerPorcentajePersonal() ?> de todas las secciones</small>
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

      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba1 -->
    </div>

    <div id="prueba2">
      <div class="invoice-box">
        <!-- Reporte Canvas -->
        <table class="tb2" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Canvas</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_1->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-handshake-o fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_1" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_1->pregunta_fija ?></p>
                        <?php foreach ($area_1->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
             </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_2->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-briefcase fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_2" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_2->pregunta_fija ?></p>
                        <?php foreach ($area_2->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_3->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-star fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_3" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_3->pregunta_fija ?></p>
                        <?php foreach ($area_3->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_4->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-gift fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_4" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_4->pregunta_fija ?></p>
                        <?php foreach ($area_4->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_5->nombre ?>
                        <div class="card-action">
                          <i class="fa fa-heart fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_5" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_5->pregunta_fija ?></p>
                        <?php foreach ($area_5->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_7->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-users fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_7" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_7->pregunta_fija ?></p>
                        <?php foreach ($area_7->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_6->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-truck fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_6" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_6->pregunta_fija ?></p>
                        <?php foreach ($area_6->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_8->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-file-text-o fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_8" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_8->pregunta_fija ?></p>
                        <?php foreach ($area_8->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_9->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-money fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_9" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_9->pregunta_fija ?></p>
                        <?php foreach ($area_9->obtenerRespuestas() as $respuesta) {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>


        <!-- Reporte Análisis -->
        <div class="html2pdf__page-break"></div>
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Análisis del entorno</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="card-header bg-warning" id="encabezado_1"><?= $entorno_1->nombre ?></div>
        <?= $widgetRespuestas1->renderItems(); ?>

        <div class="card-header bg-warning" id="encabezado_2"><?= $entorno_2->nombre ?></div>
        <?= $widgetRespuestas2->renderItems(); ?>

        <div class="card-header bg-warning" id="encabezado_3"><?= $entorno_3->nombre ?></div>
        <?= $widgetRespuestas3->renderItems(); ?>

        <div class="card-header bg-warning" id="encabezado_4"><?= $entorno_4->nombre ?></div>
        <?= $widgetRespuestas4->renderItems(); ?>

      <!-- Cierre Invoice -->
      </div>
    <!-- Cierre Prueba2 -->
    </div>

    <div id="prueba3">
      <div class="invoice-box">
        <!-- Reporte FODA -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb3" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>FODA</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="card-header bg-warning" id="encabezado_1">Fortalezas <i class="fa fa-thumbs-up float-right"></i></div>
        <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_1">
            <div class="col-sm-8 encabezado_fila">Respuesta</div>
            <div class="col-sm-2 encabezado_fila">Canvas</div>
            <div class="col-sm-2 encabezado_fila">BSC</div>
        </div>
        <?= $widgetRespFoda1->renderItems(); ?>

        <div class="card-header bg-warning separador_titulo" id="encabezado_2">Oportunidades <i class="fa fa-heart float-right"></i></div>
        <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_2">
            <div class="col-sm-8 encabezado_fila">Respuesta</div>
            <div class="col-sm-2 encabezado_fila">Canvas</div>
            <div class="col-sm-2 encabezado_fila">BSC</div>
        </div>
        <?= $widgetRespFoda2->renderItems(); ?>

        <div class="card-header bg-warning separador_titulo" id="encabezado_3">Debilidades <i class="fa fa-thumbs-down float-right"></i></div>
        <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_3">
            <div class="col-sm-8 encabezado_fila">Respuesta</div>
            <div class="col-sm-2 encabezado_fila">Canvas</div>
            <div class="col-sm-2 encabezado_fila">BSC</div>
        </div>
        <?= $widgetRespFoda3->renderItems(); ?>

        <div class="card-header bg-warning separador_titulo" id="encabezado_4">Amenazas <i class="fa fa-exclamation-triangle float-right"></i></div>
        <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_4">
            <div class="col-sm-8 encabezado_fila">Respuesta</div>
            <div class="col-sm-2 encabezado_fila">Canvas</div>
            <div class="col-sm-2 encabezado_fila">BSC</div>
        </div>
        <?= $widgetRespFoda4->renderItems(); ?>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba3 -->
    </div>

    <div id="prueba4">
      <div class="invoice-box">
        <!-- Reporte COMPETENCIAS -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb4" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Competencias centrales</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <?= $widgetAreas->renderItems(); ?>

        <div class="form-group mt-4 px-2 fila_reporte_comp">
          <label class="col-form-label form-control-label">¿Cuál es tu promesa de marca?</label>
          <p class="promesa_campo"><?= $promesa->promesa ?></p>
        </div>

        <div class="html2pdf__page-break"></div>
        <div class="col-lg-12 c-final fila_reporte_comp">
            <div class="card mb-0">
              <div class="card-body">
                <div class="row text-center" id="legend"></div>
                <div class="row mt-4">
                  <div class="col-md-12">
                    <div id="line-chart"></div>
                  </div>
                </div>
              </div>
            </div>
        </div>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba4 -->
    </div>

    <div id="prueba5">
      <div class="invoice-box">
        <!-- Reporte MISIÓN -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb5" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Misión</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="row mx-2 mb-5 fila_reporte_mision">
          <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
            <label class="form-control-label float_left mb-0"><?= $parametros->pregunta_1 ?></label>
            <label class="form-control-label float_right mb-0">1</label>
                      <br>
            <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_1 : '' ?></p>
          </div>
        </div>

        <div class="row mx-2 mb-5 fila_reporte_mision">
          <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
            <label class="form-control-label float_left mb-0"><?= $parametros->pregunta_2 ?></label>
            <label class="form-control-label float_right mb-0">2</label>
            <br>
            <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_2 : '' ?></p>
          </div>
        </div>

        <div class="row mx-2 mb-5 fila_reporte_mision">
          <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
            <label class="form-control-label float_left mb-0"><?= $parametros->pregunta_3 ?></label>
            <label class="form-control-label float_right mb-0">3</label>
            <br>
            <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_3 : '' ?></p>
          </div>
        </div>

        <div class="row mx-2 mb-5 fila_reporte_mision">
          <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
            <label class="form-control-label float_left mb-0"><?= $parametros->pregunta_4 ?></label>
            <label class="form-control-label float_right mb-0">4</label>
            <br>

            <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_4 : '' ?></p>
          </div>
        </div>

        <div class="row mx-2 mt-1 fila_reporte_mision">
          <div class="col-sm-12 form-group">
            <label class="form-control-label">Misión:</label>
            <p class="mb-0 contenido_pregunta contenido_mision"><?= $mision ? $mision->mision : '' ?></p>
          </div>
        </div>


        <!-- Reporte PROPÓSITO -->
        <div class="html2pdf__page-break"></div>
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Propósito</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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
        <div id="diagrama" class="row mt-5">
          <div class="col-lg-6">
            <div class="row">
              <div class="col-lg-12">
                <div id="contenedor_1">
                  <span id="titulo_inicio" class="campo_titulo">¿Que hace hoy tu empresa?</span>
                  <p id="campo_1" class="campo_texto mb-0"><?= $proposito ? $proposito->pregunta_1 : '' ?></p>
                </div>
              </div>
            </div>

            <div class="row" style="margin-top: 70px;">
              <div class="col-lg-12">
                <ul class="circle-container" style="background-image: url(<?= Url::to('@web/images/Imagen1.png') ?>); background-repeat: no-repeat; background-size: contain;">
                  <li id="punto_1" data-orientation="1" data-side="Left" class="punto_btn"><img src="<?= Url::to('@web/images/numero_1.png') ?>"></li>
                  <li id="punto_2" data-orientation="4" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_2.png') ?>"></li>
                  <li id="punto_3" data-orientation="2" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_3.png') ?>"></li>
                  <li id="punto_4" data-orientation="2" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_4.png') ?>"></li>
                  <li id="punto_5" data-orientation="5" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_5.png') ?>"></li>
                  <li id="punto_6" data-orientation="3" data-side="Left" class="punto_btn"><img src="<?= Url::to('@web/images/numero_6.png') ?>"></li>
                </ul>
              </div>
            </div>

            <div class="row" style="margin-top: 70px;">
              <div class="col-lg-12">
                <div id="contenedor_6">
                  <span id="titulo_final" class="campo_titulo"><b>¿Por qué es importante?</b></span>
                  <p id="campo_6" class="campo_texto mb-0"><?= $proposito ? $proposito->pregunta_6 : 'Tu proposito central es: ' ?></p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="row">
              <div class="col-lg-12">
                <div id="contenedor_2" class="contenedor_campo">
                  <div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Por qué es importante?</div>
                  <div class="rectangle"><p class="campo_texto mb-0" id="campo_2"><?= $proposito ? $proposito->pregunta_2 : '' ?></p></div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12">
                <div id="contenedor_3" class="contenedor_campo">
                  <div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Que impacto tiene?</div>
                  <div class="rectangle"><p class="campo_texto mb-0" id="campo_3" name="pregunta_3"><?= $proposito ? $proposito->pregunta_3 : '' ?></p></div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12">
                <div id="contenedor_4" class="contenedor_campo">
                  <div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Por qué es importante?</div>
                  <div class="rectangle"><p class="campo_texto mb-0" id="campo_4" name="pregunta_4"><?= $proposito ? $proposito->pregunta_4 : '' ?></p></div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12">
                <div id="contenedor_5" class="contenedor_campo">
                  <div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Que impacto tiene?</div>
                  <div class="rectangle"><p class="campo_texto mb-0" id="campo_5" name="pregunta_5"><?= $proposito ? $proposito->pregunta_5 : '' ?></p></div>
                </div>
              </div>
            </div>

          </div>
        </div>

      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba5 -->
    </div>

    <div id="prueba6">
      <div class="invoice-box">
        <!-- Reporte VISIÓN -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb6" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Visión</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="card-header bg-warning fila_reporte_vision">Visión a 25 años</div>
        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12" id="cont_1">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_1 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision_25 : '' ?></span>
          </div>
        </div>

        <div class="card-header bg-warning fila_reporte_vision">Visión a 5 años</div>
        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12" id="cont_2">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_2 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision_5 : '' ?></span>
          </div>
        </div>

        <div class="card-header bg-warning fila_reporte_vision">¿Cómo nos ven en unos años?</div>
        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12 c-col" id="cont_3">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_3 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_1 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12 c-col" id="cont_4">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_4 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_2 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12 c-col" id="cont_5">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_5 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_3 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12 c-col" id="cont_6">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_6 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_4 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12 c-col" id="cont_7">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_7 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_5 : '' ?></span>
          </div>
        </div>

        <div class="card-header bg-warning fila_reporte_vision">Versión definitiva a 5 años</div>
        <div class="row mx-0 fila_reporte_vision">
          <div class="form-group col-lg-12" id="cont_8">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_8 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision : '' ?></span>
          </div>
        </div>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba6 -->
    </div>

    <div id="prueba7">
      <div class="invoice-box">
        <!-- Reporte MOTOR ECONÓMICO -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb6" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Motor Económico</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="card-header bg-warning fila_reporte">Indicadores Seleccionados y Superseleccionados</div>

        <?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
          if($respuesta_area->id_area != '-1')
          $area_motor = AreasMotor::findOne($respuesta_area->id_area);
        ?>

          <?php if($respuesta_area->id_area == '-1'){ ?>
            <div class="row mx-2 fila_reporte_me"><h6 class="mt-3 contenido_titulo"><?= $respuesta_area->descripcion ?></h6></div>
          <?php }else{ ?>
            <div class="row mx-2 fila_reporte_me"><h6 class="mt-3 contenido_titulo"><?= $area_motor->nombre ?></h6></div>
          <?php } ?>

          <div class="row mx-2 fila_reporte_me">
            <?php foreach ($indicadores as $key_indicador => $indicador) { ?>
              <?php if ($indicador['id_respuesta_area'] == $respuesta_area->id) { ?>
                <div class="col">
                  <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                    <input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="<?= $indicador->id ?>"<?= ' disabled checked' ?> />
                    <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>"><?= $indicador['indicador'] ?></label>
                  </div>
                </div>
                <?php if ((($key_indicador + 1) % 3 == 0) && $key_indicador > 0) { ?>
                  </div>
                  <div class="row mx-2 fila_reporte_me">
                <?php } ?>
              <?php } ?>
            <?php } ?>
          </div>

        <?php } ?>


        <div class="card-header bg-warning mt-3 fila_reporte_me">Indicadores Superseleccionados</div>

        <div class="row mx-2 fila_reporte_me">
          <?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
            if($respuesta_area->id_area != '-1')
            $area_motor = AreasMotor::findOne($respuesta_area->id_area); ?>

              <?php if($respuesta_area->id_area == '-1'){ ?>
                <div class="col-md-6"><h6 class="mt-3 contenido_titulo"><?= $respuesta_area->descripcion ?></h6>
              <?php }else{ ?>
                <div class="col-md-6"><h6 class="mt-3 contenido_titulo"><?= $area_motor->nombre ?></h6>
              <?php } ?>
                <?php $bandera = 0; ?>
                <?php foreach ($indicadores as $key_indicador => $indicador) { ?>
                  <?php if ($indicador['id_respuesta_area'] == $respuesta_area->id && $indicador['orden'] == '1') { ?>
                      <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                        <input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="<?= $indicador->id ?>"<?= ' disabled checked' ?> />
                        <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>"><?= $indicador['indicador'] ?></label>
                      </div>
                      <?php $bandera = 1; ?>
                  <?php } ?>
                <?php } ?>

                <?php if ($bandera == 0){ ?>
                    <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                      <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>">Sin indicador</label>
                    </div>
                <?php } ?>
              </div>
              <?php if ((($key_area + 1) % 2 == 0) && $key_area > 0) { ?>
                </div>
                <div class="row mx-2 fila_reporte_me">
              <?php } ?>
          <?php } ?>
        </div>

        <div class="card-header bg-warning mt-3 fila_reporte_me">Definición del motor económico</div>

        <div class="row mx-2 fila_reporte_me">
          <div class="form-group col-lg-12" id="contenedor_2">
            <h6 class="mt-3 contenido_titulo"><?= $pregunta_duda_3->pregunta ?></h6>
            <span class="contenido_respuesta contenido_check"><?= $indicador_principal ? $indicador_principal->indicador : '' ?></span>
          </div>
        </div>

        <div class="row mx-2 fila_reporte_me">
          <div class="form-group col-lg-12" id="contenedor_2">
            <h6 class="mt-3 contenido_titulo"><?= $pregunta_duda_4->pregunta ?></h6>
            <span class="contenido_respuesta contenido_check"><?= $respuesta_motor->descripcion ? $respuesta_motor->descripcion : '----------' ?></span>
          </div>
        </div>
      <!-- </div> -->
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba7 -->
    </div>

    <div id="prueba8">
      <div class="invoice-box">
        <!-- Reporte CANVAS FUTURO -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb8" cellpadding="0" cellspacing="0">
              <tr class="top">
                  <td class="title text-left">
                      <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                  </td>
                  <td class="text-center texto-superior">
                      <b>Canvas Futuro</b><br>
                      <p class="subtitulo_tipo mb-0">Reporte personal</p>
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


        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_1_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-handshake-o fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_1" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_1_cf->pregunta_fija ?></p>
                        <?php foreach ($area_1_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
              </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_2_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-briefcase fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_2" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_2_cf->pregunta_fija ?></p>
                        <?php foreach ($area_2_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_cf mb-3">
          <div class="card mb-0">
            <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
              <div class="card-title fuente_titulo_canvas">
                <?= $area_3_cf->nombre ?>
                <div class="card-action">
                  <i class="fa fa-star fuente_icono_canvas2"></i>
                </div>
              </div>
            </div>
            <div class="card-body pt-0 p-2">
              <div id="body_3" class="mb-0">
                <p class="fuente_pregunta_canvas mb-1"><?= $area_3_cf->pregunta_fija ?></p>
                <?php foreach ($area_3_cf->obtenerRespuestas() as $respuesta) {
                  if($respuesta->id_canvas == 0){
                    if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                      echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                    }
                    if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                      echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                    }
                  } else {
                    echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                  }
                } ?>
              </div>

            </div>
          </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_4_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-gift fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_4" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_4_cf->pregunta_fija ?></p>
                        <?php foreach ($area_4_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_5_cf->nombre ?>
                        <div class="card-action">
                          <i class="fa fa-heart fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_5" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_5_cf->pregunta_fija ?></p>
                        <?php foreach ($area_5_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_7_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-users fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_7" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_7_cf->pregunta_fija ?></p>
                        <?php foreach ($area_7_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
              </div>
        </div>

        <div class="fila_reporte_cf mb-3">
          <div class="card mb-0">
                    <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_6_cf->nombre ?>
                        <div class="card-action">
                                <i class="fa fa-truck fuente_icono_canvas2"></i>
                    </div>
                    </div>
                    </div>
                    <div class="card-body pt-0 p-2">
                        <div id="body_6" class="mb-0">
                            <p class="fuente_pregunta_canvas mb-1"><?= $area_6_cf->pregunta_fija ?></p>
                            <?php foreach ($area_6_cf->obtenerRespuestas() as $respuesta) {
                              if($respuesta->id_canvas == 0){
                                if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                                  echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                                }
                                if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                                  echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                                }
                              } else {
                                echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                              }
                            } ?>
                        </div>

                    </div>
            </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_8_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-file-text-o fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_8" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_8_cf->pregunta_fija ?></p>
                        <?php foreach ($area_8_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_cf mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_9_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-money fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_9" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_9_cf->pregunta_fija ?></p>
                        <?php foreach ($area_9_cf->obtenerRespuestas() as $respuesta) {
                          if($respuesta->id_canvas == 0){
                            if ((\Yii::$app->user->getIdentity()->id_tipo_cliente == 2) && ($respuesta->id_usuario == \Yii::$app->user->getIdentity()->id)) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                            }
                          } else {
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
                          }
                        } ?>
                    </div>

                </div>
            </div>
        </div>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba8 -->
    </div>

    <div id="prueba9">
      <div class="invoice-box">
        <!-- Reporte Objetivos Estratégicos -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb9" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Objetivos estratégicos</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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

        <div class="card-header bg-warning fila_reporte_oe">Mapa estratégico</div>

        <?php foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
          $opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
        ?>

          <div class="row mx-2 my-3 cuadro_mision_reporte fila_reporte_oe">
            <label class="col-sm-12 form-control-label float_left mb-0"><?= $opcion_perspectiva->nombre ?></label>
            <?php foreach ($opcion_perspectiva->obtenerObjetivosOrdenados() as $objetivo) { ?>
              <div class="col-sm-4">
                <p class="contenido_objetivo"><?= $objetivo->objetivo ?></p>
              </div>
            <?php } ?>
          </div>
        <?php } ?>


        <div class="card-header bg-warning mt-5 fila_reporte_oe">Definición de objetivos</div>

        <?php foreach ($objetivos_totales as $key_objetivo => $objetivo) { ?>
          <div class="row mx-2 my-3 fila_reporte_oe">
            <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
              <label class="form-control-label float_left mb-0"><?= $objetivo->objetivo ?></label>
              <br>
              <p class="mb-0 contenido_definicion"><?= $objetivo->definicion != '' ? $objetivo->definicion : 'Sin definición' ?></p>
            </div>
          </div>
        <?php } ?>

        <div class="card-header bg-warning mt-5 mb-3 fila_reporte_oe">Canvas estratégico</div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_1_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-handshake-o fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_1" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_1_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a1 = $area_1_cf->obtenerObjetivos();

                        if ($resp_a1) {
                          foreach ($area_1_cf->obtenerObjetivos() as $respuesta) {
                              //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                        ?>
                    </div>

                </div>
              </div>
        </div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_2_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-briefcase fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_2" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_2_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a2 = $area_2_cf->obtenerObjetivos();

                        if ($resp_a2) {
                          foreach ($area_2_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_oe mb-3">
          <div class="card mb-0">
            <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
              <div class="card-title fuente_titulo_canvas">
                <?= $area_3_cf->nombre ?>
                <div class="card-action">
                  <i class="fa fa-star fuente_icono_canvas2"></i>
                </div>
              </div>
            </div>
            <div class="card-body pt-0 p-2">
              <div id="body_3" class="mb-0">
                <p class="fuente_pregunta_canvas mb-1"><?= $area_3_cf->pregunta_fija ?></p>
                <?php
                $resp_a3 = $area_3_cf->obtenerObjetivos();

                if ($resp_a3) {
                  foreach ($area_3_cf->obtenerObjetivos() as $respuesta) {
                    //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                    echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                 }
                }
                  ?>
              </div>

            </div>
          </div>
        </div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_4_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-gift fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_4" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_4_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a4 = $area_4_cf->obtenerObjetivos();

                        if ($resp_a4) {
                          foreach ($area_4_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>

                </div>
            </div>
        </div>
        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_5_cf->nombre ?>
                        <div class="card-action">
                              <i class="fa fa-heart fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_5" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_5_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a5 = $area_5_cf->obtenerObjetivos();

                        if ($resp_a5) {
                          foreach ($area_5_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_7_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-users fuente_icono_canvas2"></i>
                </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_7" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_7_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a7 = $area_7_cf->obtenerObjetivos();

                        if ($resp_a7) {
                          foreach ($area_7_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>

                </div>
              </div>
        </div>

        <div class="fila_reporte_oe mb-3">
          <div class="card mb-0">
            <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
              <div class="card-title fuente_titulo_canvas">
                  <?= $area_6_cf->nombre ?>
                  <div class="card-action">
                    <i class="fa fa-truck fuente_icono_canvas2"></i>
                  </div>
              </div>
            </div>
            <div class="card-body pt-0 p-2">
                <div id="body_6" class="mb-0">
                    <p class="fuente_pregunta_canvas mb-1"><?= $area_6_cf->pregunta_fija ?></p>
                    <?php
                    $resp_a6 = $area_6_cf->obtenerObjetivos();

                    if ($resp_a6) {
                      foreach ($area_6_cf->obtenerObjetivos() as $respuesta) {
                        //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                        echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                      }
                    }
                     ?>
                </div>

            </div>
          </div>
        </div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_8_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-file-text-o fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_8" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_8_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a8 = $area_8_cf->obtenerObjetivos();

                        if ($resp_a8) {
                          foreach ($area_8_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="fila_reporte_oe mb-3">
            <div class="card mb-0">
                <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
                    <div class="card-title fuente_titulo_canvas">
                        <?= $area_9_cf->nombre ?>
                        <div class="card-action">
                            <i class="fa fa-money fuente_icono_canvas2"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 p-2">
                    <div id="body_9" class="mb-0">
                        <p class="fuente_pregunta_canvas mb-1"><?= $area_9_cf->pregunta_fija ?></p>
                        <?php
                        $resp_a9 = $area_9_cf->obtenerObjetivos();

                        if ($resp_a9) {
                          foreach ($area_9_cf->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
                    </div>
                </div>
            </div>
        </div>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba9 -->
    </div>

    <div id="prueba10">
      <div class="invoice-box">
        <!-- REPORTE SEGUIMIENTO -->
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="tb10" cellpadding="0" cellspacing="0">
            <tr class="top">
                <td class="title text-left">
                    <img id="primer_logo" src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
                <td class="text-center texto-superior">
                    <b>Seguimiento de objetivos</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte personal</p>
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


        <?php foreach ($objetivos as $key_objetivo => $objetivo) { ?>

            <?php if($key_objetivo > 0){ ?>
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
            <?php } ?>

            <div class="card-header"><label class="id_objetivo contenedor_id_objetivo text-center"><?= $objetivo->obtenerIdObjetivo() ?></label> <?= $objetivo->objetivo ?></div>

            <div class="row mx-0">
                <div class="col-sm-12 form-group mb-0">
                    <label class="form-control-label mb-0">Definición</label>
                    <p class="campo_definicion"><?= $objetivo->definicion ?></p>
                </div>

                <div class="col-sm-6 form-group mb-0">
                    <label class="form-control-label mb-0">Responsable</label>
                    <p class="campo_definicion"><?= $objetivo->obtenerResponsable() ?></p>
                </div>

                <div class="col-sm-3 form-group mb-0">
                    <label class="form-control-label mb-0">Meta global</label>
                    <p class="campo_definicion"><?= $objetivo->meta_global ?></p>
                </div>

                <div class="col-sm-3 form-group mb-0">
                    <label class="form-control-label mb-0">Duración</label>
                    <p class="campo_definicion"><?= $objetivo->duracion != 1 ? $objetivo->duracion.' meses' : ' mes' ?></p>
                </div>

                <div class="col-sm-5 form-group mb-0">
                    <label class="form-control-label mb-0">Indicador</label>
                    <p class="campo_definicion"><?= $objetivo->indicador ?></p>
                </div>

                 <div class="col-sm-7 form-group mb-0">
                    <label class="form-control-label mb-0">Fórmula del indicador</label>
                    <p class="campo_definicion"><?= $objetivo->comentarios_indicador ?></p>
                </div>
            </div>

            <div class="row mx-0">
                <div class="col-sm-12 form-group mb-0">
                    <label class="form-control-label mb-0">Calendario</label>
                </div>

                <?php foreach ($planeacion_meses as $planeacion_mes) { ?>
                    <div class="col-sm-3 contenedor_mes_valor p-0 mx-0">
                        <label class="contenedor_titulo_mes"><?= $meses[$planeacion_mes->mes].' - '.$planeacion_mes->ano ?></label>
                        <?php if($objetivo->tipo_indicador != '3'){ ?>
                            <label class="contenedor_valor_mes <?= $objetivo->obtenerStatusValor($planeacion_mes->id) ?>"><?= $objetivo->obtenerValor($planeacion_mes->id) ?></label>
                        <?php }else{ ?>
                            <?php
                                $valor_select = '-';

                                if($objetivo->obtenerValor($planeacion_mes->id) == '1')
                                    $valor_select = 'Si';

                                if($objetivo->obtenerValor($planeacion_mes->id) == '2')
                                    $valor_select = 'No';
                            ?>
                            <label class="contenedor_valor_mes <?= $objetivo->obtenerStatusValor($planeacion_mes->id) ?>"><?= $valor_select ?></label>
                        <?php } ?>
                    </div>
                <?php } ?>
                <div class="col-sm-3 contenedor_mes_valor p-0 mx-0">
                    <label class="contenedor_titulo_mes">Total</label>
                    <?php if($objetivo->tipo_indicador != '3'){ ?>
                        <label class="contenedor_valor_mes <?= $objetivo->obtenerStatusValor('0') ?>"><?= number_format(floatval($objetivo->obtenerValor('0')), 2) ?></label>
                    <?php }else{ ?>
                        <?php
                            $valor_select = '-';

                            if($objetivo->obtenerValor('0') == '1')
                                $valor_select = 'Si';

                            if($objetivo->obtenerValor('0') == '2')
                                $valor_select = 'No';
                        ?>
                        <label class="contenedor_valor_mes <?= $objetivo->obtenerStatusValor('0') ?>"><?= $valor_select ?></label>
                    <?php } ?>
                </div>
            </div>

        <?php } ?>


        <?php if(count($objetivos) > 0){ ?>
            <!-- <div class="html2pdf__page-break"></div> -->
            <table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_objetivos">
                <tr>
                    <td class="title text-left p-0">
                        <img src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="max-height:50px;">
                    </td>
                    <td class="title text-right p-0">
                        <img src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                    </td>
                </tr>
            </table>
        <?php } ?>
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba10 -->
    </div>

    <div id="prueba11">
      <div class="invoice-box">
        <!-- Reporte de objetivos -->
        <div class="card-header bg-warning mb-3 fila_reporte_objetivos">Objetivos estratégicos</div>
        <div class="row mx-0 mt-4 fila_reporte_objetivos">
            <div class="col-12 col-lg-6 col-xl-4">
                <div class="media align-items-center">
                    <div id="grafica_grave" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_grave * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos graves</h6>
                        <small class="mb-0"><b><?= $meses_grave ?></b> <?= $meses_grave == '1' ? 'mes' : 'meses' ?> con clasificación grave</small>
                    </div>
                    <i class="zmdi zmdi-thumb-down text-danger fa-2x"></i>
                </div>
             </div>
             <div class="col-12 col-lg-6 col-xl-4">
                <div class="media align-items-center">
                    <div id="grafica_normal" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_normal * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos regulares</h6>
                        <small class="mb-0"><b><?= $meses_normal ?></b> <?= $meses_normal == '1' ? 'mes' : 'meses' ?> con clasificación normal</small>
                    </div>
                    <i class="zmdi zmdi-thumb-up-down text-warning fa-2x"></i>
                </div>
             </div>
             <div class="col-12 col-lg-12 col-xl-4">
                <div class="media align-items-center">
                    <div id="grafica_excelente" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_excelente * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos excelentes</h6>
                        <small class="mb-0"><b><?= $meses_excelente ?></b> <?= $meses_excelente == '1' ? 'mes' : 'meses' ?> con clasificación excelente</small>
                    </div>
                    <i class="zmdi zmdi-thumb-up text-success fa-2x"></i>
                </div>
             </div>
        </div>

        <div class="row mx-2 mt-4 fila_encabezado_tabla fila_reporte_objetivos">
            <div class="col-sm-6">
                <p class="encabezado_tabla mb-0">Objetivo</p>
            </div>
            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Objetivos graves</p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Objetivos normales</p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Objetivos excelentes</p>
            </div>
        </div>

        <?php foreach ($objetivos as $key_objetivo => $objetivo) { ?>
            <?php
                $total_meses_posibles = 0;
                $meses_grave = 0;
                $meses_normal = 0;
                $meses_excelente = 0;

                $total_meses_posibles += $objetivo->duracion;
                foreach ($planeacion_meses as $planeacion_mes) {
                    if(!$objetivo->obtenerAplica($planeacion_mes->id)){
                        $total_meses_posibles--;
                    }else{
                        if($objetivo->obtenerStatusValor($planeacion_mes->id) != ''){
                            if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'grave'){
                                $meses_grave++;
                                $general_graves++;
                            }

                            if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'normal'){
                                $meses_normal++;
                                $general_normales++;
                            }

                            if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'bueno'){
                                $meses_excelente++;
                                $general_excelentes++;
                            }
                        }
                    }
                }


                $general_totales += $total_meses_posibles;
            ?>
            <div class="row mx-2 mt-3 fila_tabla fila_reporte_objetivos">
                <div class="col-sm-6">
                    <p class="contenido_tabla mb-0"><?= $objetivo->objetivo ?></p>
                </div>
                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $meses_grave.' / '.$total_meses_posibles ?></p>
                </div>

                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $meses_normal.' / '.$total_meses_posibles ?></p>
                </div>

                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $meses_excelente.' / '.$total_meses_posibles ?></p>
                </div>
            </div>
        <?php } ?>

        <div class="row mx-2 mt-3 fila_tabla fila_reporte_objetivos">
            <div class="col-sm-6">
                <p class="encabezado_tabla mb-0 text-right">Total</p>
            </div>
            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0"><?= $general_graves.' / '.$general_totales ?></p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0"><?= $general_normales.' / '.$general_totales ?></p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0"><?= $general_excelentes.' / '.$general_totales ?></p>
            </div>
        </div>
        <!-- /Reporte de objetivos -->
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba11 -->
    </div>

    <div id="prueba12">
      <div class="invoice-box">
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_iniciativas">
            <tr>
                <td class="title text-left p-0">
                    <img src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="max-height:50px;">
                </td>
                <td class="title text-right p-0">
                    <img src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
            </tr>
        </table>

        <!-- Reporte de iniciativas -->
        <div class="card-header bg-warning mb-3 fila_reporte_iniciativas">Iniciativas</div>
        <div class="row mx-0 mt-4 fila_reporte_iniciativas">
            <div class="col-12 col-lg-6 col-xl-3">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-users text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= count($usuarios) ?></h4>
                        <p class="mb-0 ml-3 extra-small-font">Número de usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-3">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-list text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $total_iniciativas ?></h4>
                        <p class="mb-0 ml-3 extra-small-font">Total de iniciativas</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-12 col-xl-3">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-check-square-o text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $cumplimiento_global ?> %</h4>
                        <p class="mb-0 ml-3 extra-small-font">Cumplimiento (iniciativas)</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-12 col-xl-3">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-calendar text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $tiempo_transcurrido ?> %</h4>
                        <p class="mb-0 ml-3 extra-small-font">Tiempo transcurrido</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-2 mt-4 fila_encabezado_tabla fila_reporte_iniciativas">
            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Objetivo</p>
            </div>
            <div class="col-sm-6">
                <p class="encabezado_tabla mb-0">Iniciativa</p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Resultados</p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Avance</p>
            </div>
        </div>

        <?php foreach ($iniciativas as $key_iniciativa => $iniciativa) { ?>
            <?php
                $total_resultados = ResultadosIniciativas::find()->where('id_iniciativa = '.$iniciativa->id.' AND eliminado = 0')->count();
                $total_cumplidos = ResultadosIniciativas::find()->where('id_iniciativa = '.$iniciativa->id.' AND resultado = 1 AND eliminado = 0')->count();

                $general_cumplidos += $total_cumplidos;
                $general_resultados += $total_resultados;
            ?>
            <div class="row mx-2 mt-3 fila_tabla fila_reporte_iniciativas">
                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $iniciativa->obtenerObjetivo()->obtenerIdObjetivo() ?></p>
                </div>
                <div class="col-sm-6">
                    <p class="contenido_tabla mb-0"><?= $iniciativa->nombre ?></p>
                </div>
                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $total_cumplidos.'/'.$total_resultados ?></p>
                </div>

                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $iniciativa->obtenerPorcentaje().' %' ?></p>
                </div>
            </div>
        <?php } ?>

        <div class="row mx-2 mt-3 fila_tabla fila_reporte_iniciativas">
            <div class="col-sm-8">
                <p class="encabezado_tabla mb-0 text-right">Total</p>
            </div>
            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0"><?= $general_cumplidos.'/'.$general_resultados ?></p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0"><?= $general_resultados == 0 ? '0.00 %' : number_format(round((($general_cumplidos * 100) / $general_resultados), 2), 2, '.', '').' %' ?></p>
            </div>
        </div>
        <!-- /Reporte de iniciativas -->
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba12 -->
    </div>

    <div id="prueba13">
      <div class="invoice-box">
        <!-- <div class="html2pdf__page-break"></div> -->
        <table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_resultados">
            <tr>
                <td class="title text-left p-0">
                    <img src="<?= file_exists(\Yii::$app->user->getIdentity()->obtenerCliente()->getPath()) ? \Yii::$app->user->getIdentity()->obtenerCliente()->getUrl().'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="max-height:50px;">
                </td>
                <td class="title text-right p-0">
                    <img src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : Url::to('@web/images/logo_color_wbk.png') ?>" style="width:100%; max-width:100px;">
                </td>
            </tr>
        </table>

        <!-- Reporte de resultados clave -->
        <div class="card-header bg-warning mb-3 fila_reporte_resultados">Resultados clave</div>
        <div class="row mx-0 mt-4 fila_reporte_resultados">
            <div class="col-md-12 form-group text-center">
                <label class="form-control-label label_boton">Porcentaje respecto a resultados:  <span id="porcentaje_numero" class="espacio_porcentaje"> <?= $porcentaje_total ?> %</span></label>

                <div class="progress-wrapper">
                    <div class="progress mb-4" style="height:7px;">
                        <div id="pb_obj" class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:<?= $porcentaje_total ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-2 mt-4 fila_encabezado_tabla fila_reporte_resultados">
            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Objetivo</p>
            </div>
            <div class="col-sm-5">
                <p class="encabezado_tabla mb-0">Resultado clave</p>
            </div>

            <div class="col-sm-3">
                <p class="encabezado_tabla mb-0">Semana/Año</p>
            </div>

            <div class="col-sm-2">
                <p class="encabezado_tabla mb-0">Estatus</p>
            </div>
        </div>

        <?php foreach ($resultados as $key => $res) { ?>
            <?php
                $resp_obj = RespuestasObjetivos::find()->where('id = '.$res['id_respuesta_objetivo'])->one();

                $fecha = explode('-',$res['fecha']);
                $date = new DateTime($res['fecha']);
                $week = $date->format("W");
            ?>
            <div class="row mx-2 mt-3 fila_tabla fila_reporte_resultados">
                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $resp_obj->obtenerIdObjetivo() ?></p>
                </div>
                <div class="col-sm-5">
                    <p class="contenido_tabla mb-0"><?= $res['nombre'] ?></p>
                </div>
                <div class="col-sm-3">
                    <p class="contenido_tabla mb-0"><?= 'Semana '.$week.'-'.$fecha[0] ?></p>
                </div>

                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $res['resultado'] == '1' ? 'Resuelto' : 'Pendiente' ?></p>
                </div>
            </div>
        <?php } ?>
        <?php foreach ($resultados as $key => $res) { ?>
            <?php
                $resp_obj = RespuestasObjetivos::find()->where('id = '.$res['id_respuesta_objetivo'])->one();

                $fecha = explode('-',$res['fecha']);
                $date = new DateTime($res['fecha']);
                $week = $date->format("W");
            ?>
            <div class="row mx-2 mt-3 fila_tabla fila_reporte_resultados">
                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $resp_obj->obtenerIdObjetivo() ?></p>
                </div>
                <div class="col-sm-5">
                    <p class="contenido_tabla mb-0"><?= $res['nombre'] ?></p>
                </div>
                <div class="col-sm-3">
                    <p class="contenido_tabla mb-0"><?= 'Semana '.$week.'-'.$fecha[0] ?></p>
                </div>

                <div class="col-sm-2">
                    <p class="contenido_tabla mb-0"><?= $res['resultado'] == '1' ? 'Resuelto' : 'Pendiente' ?></p>
                </div>
            </div>
        <?php } ?>
        <!-- /Reporte de resultados clave -->
      <!-- Cierre invoice-box -->
      </div>
    <!-- Cierre Prueba13 -->
    </div>


    <div id="diagrama3">

    </div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['diagnostico/resultado', 'id' => $diagnostico2->id]) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
