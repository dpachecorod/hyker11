<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;

$this->registerCssFile('@web/css/valores/reporte_general.css');

$this->registerJsFile('@web/js/valores/reporte_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte general';
//
// $this->params['breadcrumbs'][] = 'Resultados';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'valores/reporte-general';
// $this->params['ruta_breadcrumbs'][] = '';

$cont = 0;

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
                    <b>Valores</b><br>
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

        <?php
          foreach ($valores_apl as $key_valor => $valor) { ?>
            <?php
            if ($cont == 0 || ($valores_apl[$cont-1]['val_id'] != $valor['val_id'])) { ?>
              <div class="card-header bg-warning fila_reporte<?= $cont > 0 ? ' mt-3' : '' ?>"><?= $valor['valor'] ?></div>
          <?php }
            $cont++;
            ?>

            <div class="row mx-0 fila_reporte">
              <div class="form-group col-lg-12 mb-0">
                <h6 class="mt-3 contenido_titulo">-Usuario</h6>
                <span class="contenido_respuesta"><?= $valor['nombre'].' '.$valor['apellido'] ?></span>
              </div>
            </div>

            <div class="row mx-0 fila_reporte">
              <div class="form-group col-lg-12 mb-0">
                <h6 class="mt-3 contenido_titulo">Definición</h6>
                <span class="contenido_respuesta"><?= $definicion[$cont - 1] ?></span>
              </div>
            </div>

            <div class="row mx-0 fila_reporte">
              <div class="form-group col-lg-12 mb-0">
                <h6 class="mt-3 contenido_titulo">¿Como aplicarias este valor con tus clientes?</h6>
                <span class="contenido_respuesta"><?= $valor['clientes'] ?></span>
              </div>
            </div>

            <div class="row mx-0 fila_reporte">
              <div class="form-group col-lg-12 mb-0">
                <h6 class="mt-3 contenido_titulo">¿Como aplicarias este valor con tus proveedores?</h6>
                <span class="contenido_respuesta"><?= $valor['proveedores'] ?></span>
              </div>
            </div>

            <div class="row mx-0 fila_reporte">
              <div class="form-group col-lg-12 mb-0">
                <h6 class="mt-3 contenido_titulo">¿Como aplicarias este valor con tus colaboradores?</h6>
                <span class="contenido_respuesta"><?= $valor['colaboradores'] ?></span>
              </div>
            </div>
        <?php } ?>


      </div>
    </div>
  </div>


  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['valores/resumen']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
