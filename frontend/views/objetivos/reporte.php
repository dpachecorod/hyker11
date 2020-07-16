<?php

use yii\helpers\Url;

use common\models\RespuestasCanvasFuturo;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;
use common\models\PerspectivasAnalisis;

$this->registerCssFile('@web/css/objetivos/reporte.css');

$this->registerJsFile('@web/js/objetivos/reporte.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte';
//
// $this->params['breadcrumbs'][] = 'Resultados';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'objetivos/reporte';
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

        <div class="card-header bg-warning fila_reporte">Mapa estratégico</div>

        <?php foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
          $opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
        ?>

          <div class="row mx-2 my-3 cuadro_mision_reporte fila_reporte">
            <label class="col-sm-12 form-control-label float_left mb-0"><?= $opcion_perspectiva->nombre ?></label>
            <?php foreach ($opcion_perspectiva->obtenerObjetivosOrdenados() as $objetivo) { ?>
              <div class="col-sm-4">
                <p class="contenido_objetivo"><?= $objetivo->objetivo ?></p>
              </div>
            <?php } ?>
          </div>
        <?php } ?>


        <div class="card-header bg-warning mt-5 fila_reporte">Definición de objetivos</div>

        <?php foreach ($objetivos_totales as $key_objetivo => $objetivo) { ?>
          <div class="row mx-2 my-3 fila_reporte">
            <div class="col-sm-12 form-group cuadro_mision_reporte mb-0">
              <label class="form-control-label float_left mb-0"><?= $objetivo->objetivo ?></label>
              <br>
              <p class="mb-0 contenido_definicion"><?= $objetivo->definicion != '' ? $objetivo->definicion : 'Sin definición' ?></p>
            </div>
          </div>
        <?php } ?>

        <div class="card-header bg-warning mt-5 mb-3 fila_reporte">Canvas estratégico</div>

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
                        <?php
                        // echo "<pre>";
                        // print_r($area_1->obtenerRespuestasObjCanv());
                        // exit();
                        //$resp_a1 = $area_1->obtenerRespuestasObjCanv();
                        $resp_a1 = $area_1->obtenerObjetivos();

                        if ($resp_a1) {
                          foreach ($area_1->obtenerObjetivos() as $respuesta) {
                              //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                              echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                        <?php
                        $resp_a2 = $area_2->obtenerObjetivos();
                        // echo "<pre>";
                        // print_r($resp_a2[0]);
                        // exit();
                        if ($resp_a2) {
                          foreach ($area_2->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                <?php
                $resp_a3 = $area_3->obtenerObjetivos();

                if ($resp_a3) {
                  foreach ($area_3->obtenerObjetivos() as $respuesta) {
                    //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                    echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                 }
                }
                  ?>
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
                        <?php
                        $resp_a4 = $area_4->obtenerObjetivos();

                        if ($resp_a4) {
                          foreach ($area_4->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                        <?php
                        $resp_a5 = $area_5->obtenerObjetivos();

                        if ($resp_a5) {
                          foreach ($area_5->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                        <?php
                        $resp_a7 = $area_7->obtenerObjetivos();

                        if ($resp_a7) {
                          foreach ($area_7->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                    <?php
                    $resp_a6 = $area_6->obtenerObjetivos();

                    if ($resp_a6) {
                      foreach ($area_6->obtenerObjetivos() as $respuesta) {
                        //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                        echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                      }
                    }
                     ?>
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
                        <?php
                        $resp_a8 = $area_8->obtenerObjetivos();

                        if ($resp_a8) {
                          foreach ($area_8->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
                        <?php
                        $resp_a9 = $area_9->obtenerObjetivos();

                        if ($resp_a9) {
                          foreach ($area_9->obtenerObjetivos() as $respuesta) {
                            //$resp_canvas = RespuestasCanvasFuturo::find()->where('id = '.$respuesta->id_respuesta_canvas_futuro.' AND eliminado = 0')->one();
                            echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
                          }
                        }
                         ?>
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
      <a href="<?= Url::to(['objetivos/desarrollo']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
