<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;

$this->registerCssFile('@web/css/mision/reporte_p_general.css');

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery3.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery-ui-1.10.4.custom.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/js/mision/reporte_p_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte General Propósito';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'mision/reporte-proposito-general';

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
                    <b>Propósito</b><br>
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
        <div class="row mt-5">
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

      </div>
    </div>


    <div id="reporte">

    </div>


  </div>

  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['mision/proposito']) ?>" class="btn btn-primary btn_volver"  style="position: absolute; z-index: 100000;"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
