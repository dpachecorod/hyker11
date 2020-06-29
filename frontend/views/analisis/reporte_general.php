<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\SlidesInicio;

$session = Yii::$app->session;

$this->registerCssFile('@web/css/analisis/reporte_general.css');
$this->registerJsFile('@web/js/analisis/reporte_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'itemView' => '_reporte_gen_resp',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't1 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas2 = ListView::begin([
    'dataProvider' => $respuestas2DataProvider,
    'itemView' => '_reporte_gen_resp',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't2 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas3 = ListView::begin([
    'dataProvider' => $respuestas3DataProvider,
    'itemView' => '_reporte_gen_resp',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't3 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas4 = ListView::begin([
    'dataProvider' => $respuestas4DataProvider,
    'itemView' => '_reporte_gen_resp',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 't4 my-3 fila_respuesta',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Reporte general';
//
// $this->params['breadcrumbs'][] = 'Análisis del entorno';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'analisis/reporte-general';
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
                            <b>Análisis del entorno</b><br>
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

                <div class="card-header bg-warning" id="encabezado_1"><?= $entorno_1->nombre ?></div>
                <?= $widgetRespuestas1->renderItems(); ?>

                <div class="card-header bg-warning" id="encabezado_2"><?= $entorno_2->nombre ?></div>
                <?= $widgetRespuestas2->renderItems(); ?>

                <div class="card-header bg-warning" id="encabezado_3"><?= $entorno_3->nombre ?></div>
                <?= $widgetRespuestas3->renderItems(); ?>

                <div class="card-header bg-warning" id="encabezado_4"><?= $entorno_4->nombre ?></div>
                <?= $widgetRespuestas4->renderItems(); ?>
            </div>
        </div>
	</div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['analisis/general']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
