<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;


$this->registerCssFile('@web/css/canvas/reporte.css');
$this->registerJsFile('@web/js/canvas-futuro/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte';
//
// $this->params['breadcrumbs'][] = 'Canvas futuro';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'canvas-futuro/instrucciones';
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

        </div>
    </div>
  </div>

  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['canvas-futuro/lienzo']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
