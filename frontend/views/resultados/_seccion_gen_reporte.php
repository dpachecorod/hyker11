<?php

use yii\helpers\Url;

use common\models\PreguntasDiagnostico;
use common\models\DiagnosticosEmpresariales;

$session = Yii::$app->session;
$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
$preguntas = PreguntasDiagnostico::find()->select(['preguntas_diagnostico.*', 'respuestas_diagnostico.contestada', 'respuestas_diagnostico.valor'])
            ->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')
            ->where('respuestas_diagnostico.id_diagnostico = '.$id_diagnostico.' AND preguntas_diagnostico.id_seccion = '.$model->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')
            ->all();

$diagnostico = DiagnosticosEmpresariales::find()->where('id_cliente = '.$planeacion->id_cliente.' and eliminado = 0')->one();
?>

<div class="card-header fila_reporte"><?= $model->nombre ?></div>
<div class="row mx-0 margin_inferior fila_reporte">
    <div class="col-sm-4 p-1 text-right white_space_unset fuente_encabezado">Favorable</div>
    <div class="col-sm-4 row">
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado">100%</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> 75%</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> 50%</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> 25%</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado">  0%</div>
    </div>
    <div class="col-sm-4 p-1 text-left white_space_unset fuente_encabezado">Desfavorable</div>
</div>
<div class="row mx-0 margin_inferior fila_reporte">
    <div class="col-sm-4 p-1 text-right white_space_unset fuente_encabezado"></div>
    <div class="col-sm-4 row">
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado">😁</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> 😃</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> 😊</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado"> ☹️</div>
        <div scope="col" class="p-1 text-center white_space_unset col fuente_encabezado">  😢</div>
    </div>
    <div class="col-sm-4 p-1 text-left white_space_unset fuente_encabezado"></div>
</div>

<?php foreach ($preguntas as $pregunta) {

  $val = $diagnostico->obtenerPromedioPregunta($pregunta->id);
  ?>
    <div class="row mx-0 margin_inferior fila_reporte">
        <div class="col-sm-4 p-1 text-right white_space_unset text_pregunta"><?= $pregunta->favorable ?></div>
        <div class="col-sm-4 row">
            <div class="p-1 text-center white_space_unset col">
                <div class="container">
                    <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_100" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="100"<?= $pregunta->contestada == '1' && ($val < '101' && $val > '87.4') ? ' checked' : '' ?> disabled />
                    <span class="checkmark"></span>
                    <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_100"></label>
                </div>
            </div>
            <div class="p-1 text-center white_space_unset col">
                <div class="container">
                    <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_75" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="75"<?= $pregunta->contestada == '1' && ($val < '87.5' && $val > '62.4') ? ' checked' : '' ?> disabled />
                    <span class="checkmark"></span>
                    <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_75"></label>
                </div>
            </div>
            <div class="p-1 text-center white_space_unset col">
                <div class="container">
                    <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_50" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="50"<?= $pregunta->contestada == '1' && ($val < '62.5' && $val > '37.4') ? ' checked' : '' ?> disabled />
                    <span class="checkmark"></span>
                    <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_50"></label>
                </div>
            </div>
            <div class="p-1 text-center white_space_unset col">
                <div class="container">
                    <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_25" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="25"<?= $pregunta->contestada == '1' && ($val < '37.5' && $val > '12.4') ? ' checked' : '' ?> disabled />
                    <span class="checkmark"></span>
                    <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_25"></label>
                </div>
            </div>
            <div class="p-1 text-center white_space_unset col">
                <div class="container">
                    <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_0" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="0"<?= $pregunta->contestada == '1' && ($val < '12.5' && $val >= '0') ? ' checked' : '' ?> disabled />
                    <span class="checkmark"></span>
                    <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_0"></label>
                </div>
            </div>
        </div>
        <div class="col-sm-4 p-1 text-left white_space_unset text_pregunta"><?= $pregunta->desfavorable ?></div>
    </div>
<?php } ?>
