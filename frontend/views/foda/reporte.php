<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\SlidesInicio;

$session = Yii::$app->session;

$this->registerCssFile('@web/css/foda/reporte.css');
$this->registerJsFile('@web/js/foda/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'itemView' => '_reporte_respuesta',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f1 row mx-0 my-1 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas2 = ListView::begin([
    'dataProvider' => $respuestas2DataProvider,
    'itemView' => '_reporte_respuesta',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f2 row mx-0 my-1 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas3 = ListView::begin([
    'dataProvider' => $respuestas3DataProvider,
    'itemView' => '_reporte_respuesta',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f3 row mx-0 my-1 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas4 = ListView::begin([
    'dataProvider' => $respuestas4DataProvider,
    'itemView' => '_reporte_respuesta',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'f4 row mx-0 my-1 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Reporte';
//
// $this->params['breadcrumbs'][] = 'FODA';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'foda/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

$imagenes_logo = new SlidesInicio();

setlocale(LC_TIME,"es_MX.UTF-8");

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
                <?= $widgetRespuestas1->renderItems(); ?>

                <div class="card-header bg-warning separador_titulo" id="encabezado_2">Oportunidades <i class="fa fa-heart float-right"></i></div>
                <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_2">
                    <div class="col-sm-8 encabezado_fila">Respuesta</div>
                    <div class="col-sm-2 encabezado_fila">Canvas</div>
                    <div class="col-sm-2 encabezado_fila">BSC</div>
                </div>
                <?= $widgetRespuestas2->renderItems(); ?>

                <div class="card-header bg-warning separador_titulo" id="encabezado_3">Debilidades <i class="fa fa-thumbs-down float-right"></i></div>
                <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_3">
                    <div class="col-sm-8 encabezado_fila">Respuesta</div>
                    <div class="col-sm-2 encabezado_fila">Canvas</div>
                    <div class="col-sm-2 encabezado_fila">BSC</div>
                </div>
                <?= $widgetRespuestas3->renderItems(); ?>

                <div class="card-header bg-warning separador_titulo" id="encabezado_4">Amenazas <i class="fa fa-exclamation-triangle float-right"></i></div>
                <div class="row mx-0 encabezado_cabezales" id="encabezado_cabezales_4">
                    <div class="col-sm-8 encabezado_fila">Respuesta</div>
                    <div class="col-sm-2 encabezado_fila">Canvas</div>
                    <div class="col-sm-2 encabezado_fila">BSC</div>
                </div>
                <?= $widgetRespuestas4->renderItems(); ?>
            </div>
        </div>
	</div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['foda/panel']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
