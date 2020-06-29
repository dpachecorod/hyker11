<?php

use yii\helpers\Url;
use yii\db\Query;

use yii\bootstrap\ActiveForm;

use common\models\SlidesInicio;

use common\models\AreasMotor;
use common\models\IndicadoresMotor;
use common\models\RespuestasIndicadoresAreas;

// $this->registerJsFile('@web/js/motor/indicadores.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/motor/indicadores.css', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerCssFile('@web/css/motor/reporte_general.css');
$this->registerJsFile('@web/js/motor/reporte_general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->registerJsFile('@web/plugin/html2pdf.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/Chart.js/Chart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Reporte general';
//
// $this->params['breadcrumbs'][] = 'Resultados';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'motor/reporte-general';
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
                    <b>Motor Económico</b><br>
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

        <div class="card-header bg-warning fila_reporte">Indicadores Seleccionados y Superseleccionados</div>

        <?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
          if($respuesta_area->id_area != '-1')
          $area_motor = AreasMotor::findOne($respuesta_area->id_area);
        ?>

          <?php if($respuesta_area->id_area == '-1'){ ?>
            <div class="row mx-2 fila_reporte"><h6 class="mt-3 contenido_titulo"><?= $respuesta_area->descripcion ?></h6></div>
          <?php }else{ ?>
            <div class="row mx-2 fila_reporte"><h6 class="mt-3 contenido_titulo"><?= $area_motor->nombre ?></h6></div>
          <?php } ?>

          <div class="row mx-2 fila_reporte">
            <?php foreach ($indicadores as $key_indicador => $indicador) { ?>
              <?php if ($indicador['id_respuesta_area'] == $respuesta_area->id) { ?>
                <div class="col">
                  <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                    <input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="<?= $indicador->id ?>"<?= ' disabled checked' ?> />
                    <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>"><?= $indicador['indicador'] ?></label>
                  </div>
                </div>
                <?php if ((($key_indicador + 1) % 3 == 0) && $key_indicador > 0) { ?>
                  </div>
                  <div class="row mx-2 fila_reporte">
                <?php } ?>
              <?php } ?>
            <?php } ?>
          </div>

        <?php } ?>


        <div class="card-header bg-warning mt-3 fila_reporte">Indicadores Superseleccionados</div>

        <div class="row mx-2 fila_reporte">
          <?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
            if($respuesta_area->id_area != '-1')
            $area_motor = AreasMotor::findOne($respuesta_area->id_area); ?>

              <?php if($respuesta_area->id_area == '-1'){ ?>
                <div class="col-md-6"><h6 class="mt-3 contenido_titulo"><?= $respuesta_area->descripcion ?></h6>
              <?php }else{ ?>
                <div class="col-md-6"><h6 class="mt-3 contenido_titulo"><?= $area_motor->nombre ?></h6>
              <?php } ?>
                <?php $bandera = 0; ?>
                <?php foreach ($indicadores as $key_indicador => $indicador) { ?>
                  <?php if ($indicador['id_respuesta_area'] == $respuesta_area->id && $indicador['orden'] == '1') { ?>
                      <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                        <input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="<?= $indicador->id ?>"<?= ' disabled checked' ?> />
                        <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>"><?= $indicador['indicador'] ?></label>
                      </div>
                      <?php $bandera = 1; ?>
                  <?php } ?>
                <?php } ?>

                <?php if ($bandera == 0){ ?>
                    <div class="icheck-material-primary<?= $indicador['orden'] == '1' ? ' check_primero_1' : '' ?>">
                      <label class="contenido_check" for="indicador_<?= $respuesta_area->id ?>_<?= $key_indicador + 1 ?>">Sin indicador</label>
                    </div>
                <?php } ?>
              </div>
              <?php if ((($key_area + 1) % 2 == 0) && $key_area > 0) { ?>
                </div>
                <div class="row mx-2 fila_reporte">
              <?php } ?>
          <?php } ?>
        </div>

        <div class="card-header bg-warning mt-3 fila_reporte">Definición del motor económico</div>

        <div class="row mx-2 fila_reporte">
          <div class="form-group col-lg-12" id="contenedor_2">
            <h6 class="mt-3 contenido_titulo"><?= $pregunta_duda_3->pregunta ?></h6>
            <span class="contenido_respuesta contenido_check"><?= $indicador_principal ? $indicador_principal->indicador : '' ?></span>
          </div>
        </div>

        <div class="row mx-2 fila_reporte">
          <div class="form-group col-lg-12" id="contenedor_2">
            <h6 class="mt-3 contenido_titulo"><?= $pregunta_duda_4->pregunta ?></h6>
            <span class="contenido_respuesta contenido_check"><?= $respuesta_motor->descripcion ? $respuesta_motor->descripcion : '----------' ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-12 text-center">
    <br>
    <div class="btn_group">
      <a href="<?= Url::to(['motor/motor']) ?>" class="btn btn-primary btn_volver"><i class="icon-arrow-left-circle icons"></i> <span>VOLVER</span></a>
    </div>
  </div>
</div>
