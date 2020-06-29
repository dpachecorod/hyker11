<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\SlidesInicio;
use common\models\ResultadosIniciativas;
use common\models\RespuestasObjetivos;

$this->registerCssFile('@web/css/seguimiento/reporte.css');

$this->registerJsFile('@web/js/seguimiento/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte';
//
// $this->params['breadcrumbs'][] = 'Seguimiento';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'seguimiento/calendario';
// $this->params['ruta_breadcrumbs'][] = '';

$imagenes_logo = new SlidesInicio();

setlocale(LC_TIME,"es_MX.UTF-8");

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

?>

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
                    <b>Seguimiento de objetivos</b><br>
                    <p class="subtitulo_tipo mb-0">Reporte</p>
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
            <div class="html2pdf__page-break"></div>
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


        <div class="html2pdf__page-break"></div>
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



        <div class="html2pdf__page-break"></div>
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

      </div>
    </div>
  </div>


  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['seguimiento/calendario']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
