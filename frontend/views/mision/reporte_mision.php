<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;

$this->registerCssFile('@web/css/mision/reporte_mision.css');

$this->registerJsFile('@web/js/mision/reporte_mision.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte Misión';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'mision/instrucciones';


$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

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

          			<div class="row mx-2 mb-5 fila_reporte">
          				<div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
          					<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_1 ?></label>
          					<label class="form-control-label float_right mb-0">1</label>
                              <br>
          					<p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_1 : '' ?></p>
          				</div>
          			</div>

          			<div class="row mx-2 mb-5 fila_reporte">
          				<div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
          					<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_2 ?></label>
          					<label class="form-control-label float_right mb-0">2</label>
          					<br>
                    <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_2 : '' ?></p>
          				</div>
          			</div>

          			<div class="row mx-2 mb-5 fila_reporte">
          				<div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
          					<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_3 ?></label>
          					<label class="form-control-label float_right mb-0">3</label>
          					<br>
                    <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_3 : '' ?></p>
          				</div>
          			</div>

          			<div class="row mx-2 mb-5 fila_reporte">
          				<div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
          					<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_4 ?></label>
          					<label class="form-control-label float_right mb-0">4</label>
          					<br>

                    <p class="mb-0 contenido_pregunta"><?= $mision ? $mision->pregunta_4 : '' ?></p>
          				</div>
          			</div>

            		<div class="row mx-2 mt-1 fila_reporte">
          				<div class="col-sm-12 form-group">
          					<label class="form-control-label">Misión:</label>
          					<p class="mb-0 contenido_pregunta contenido_mision"><?= $mision ? $mision->mision : '' ?></p>
          				</div>
            		</div>
            </div>
        </div>
    </div>

    <div class="col-lg-12 text-center">
        <br>
        <div class="btn_group">
            <a href="<?= Url::to(['mision/mision']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
        </div>
    </div>
</div>
