<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\SlidesInicio;

$session = Yii::$app->session;

$this->registerCssFile('@web/css/competencias/reporte.css');
$this->registerCssFile('@web/plantilla_2/plugins/morris/css/morris.css');


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/raphael/raphael-min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/morris/js/morris.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/js/competencias/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_reporte_resultado',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Reporte';
//
// $this->params['breadcrumbs'][] = 'Competencias centrales';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'competencias/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';


$cont = 0;

$imagenes_logo = new SlidesInicio();

setlocale(LC_TIME,"es_MX.UTF-8");

?>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>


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

          			<div class="form-group mt-4 px-2 fila_reporte">
          				<label class="col-form-label form-control-label">¿Cuál es tu promesa de marca?</label>
          				<p class="promesa_campo"><?= $promesa->promesa ?></p>
          			</div>

                <div class="col-lg-12 c-final fila_reporte">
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
            </div>
        </div>
    </div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['competencias/resumen']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
