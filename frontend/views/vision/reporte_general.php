<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;

$this->registerCssFile('@web/css/vision/reporte_general.css');

$this->registerJsFile('@web/js/vision/reporte_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte general';
//
// $this->params['breadcrumbs'][] = 'Resultados';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'vision/reporte-general';
// $this->params['ruta_breadcrumbs'][] = '';

$imagenes_logo = new SlidesInicio();

setlocale(LC_TIME,"es_MX.UTF-8");

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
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
                    <b>Visión</b><br>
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

        <div class="card-header bg-warning fila_reporte">Visión a 25 años</div>
  			<div class="row mx-0 fila_reporte">
  				<div class="form-group col-lg-12" id="contenedor_1">
  					<h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_1 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision_25 : '' ?></span>
  				</div>
  			</div>

        <div class="card-header bg-warning fila_reporte">Visión a 5 años</div>
        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12" id="contenedor_2">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_2 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision_5 : '' ?></span>
          </div>
        </div>

        <div class="card-header bg-warning fila_reporte">¿Cómo nos ven en unos años?</div>
        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12 c-col" id="contenedor_3">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_3 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_1 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12 c-col" id="contenedor_4">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_4 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_2 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12 c-col" id="contenedor_5">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_5 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_3 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12 c-col" id="contenedor_6">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_6 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_4 : '' ?></span>
          </div>
        </div>

        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12 c-col" id="contenedor_7">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_7 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->pregunta_5 : '' ?></span>
          </div>
        </div>

        <div class="card-header bg-warning fila_reporte">Versión definitiva a 5 años</div>
        <div class="row mx-0 fila_reporte">
          <div class="form-group col-lg-12" id="contenedor_8">
            <h6 class="mt-3 contenido_titulo"><?= $parametros_vision->pregunta_8 ?></h6>
            <span class="contenido_respuesta"><?= $vision ? $vision->vision : '' ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['vision/vision']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
