<?php

use yii\helpers\Url;

use common\models\PreguntasDiagnostico;

$session = Yii::$app->session;
$preguntas = PreguntasDiagnostico::find()->select(['preguntas_diagnostico.*', 'respuestas_diagnostico.contestada', 'respuestas_diagnostico.valor'])->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id_diagnostico.' AND preguntas_diagnostico.id_seccion = '.$model->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->all();
$sin_contestar = 0;

?>

<div class="card mb-2">
    <div class="card-header bg-warning header_seccion" data-toggle="collapse" data-target="#collapse-<?= $model->id ?>">
        <button type="button" class="fuente_titulos_secciones btn btn-link color_blanco shadow-none<?= $model->orden == '1' ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#collapse-<?= $model->id ?>" aria-expanded="true" aria-controls="collapse-<?= $model->id ?>">
            <?= $model->nombre ?>
        </button>
    </div>

    <div id="collapse-<?= $model->id ?>" class="collapse<?= $model->orden == '1' ? ' show' : ' ' ?>" data-parent="#contenedor_secciones">
        <div class="card-body p-0">
            <!-- <div class="table-responsive"> -->
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th scope="col" class="p-1 text-right white_space_unset width_40_percent">Favorable</th>
                            <th scope="col" class="p-1 text-center white_space_unset">100%</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> 75%</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> 50%</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> 25%</th>
                            <th scope="col" class="p-1 text-center white_space_unset">  0%</th>
                            <th scope="col" class="p-1 text-left white_space_unset width_40_percent">Desfavorable</th>
                        </tr>
                        <tr>
                            <th scope="col" class="p-1 text-right white_space_unset width_40_percent"></th>
                            <th scope="col" class="p-1 text-center white_space_unset">😁</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> 😊</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> 🙂</th>
                            <th scope="col" class="p-1 text-center white_space_unset"> ☹️</th>
                            <th scope="col" class="p-1 text-center white_space_unset">  😢</th>
                            <th scope="col" class="p-1 text-left white_space_unset width_40_percent"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($preguntas as $pregunta) { ?>
                            <?php
                                if($pregunta->contestada == '0')
                                    $sin_contestar++;
                            ?>
                            <tr>
                                <td class="p-1 text-right white_space_unset width_40_percent"><?= $pregunta->favorable ?></td>
                                <td class="p-1 text-center white_space_unset">
                                    <div class="icheck-material-warning">
                                        <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_100" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="100"<?= $pregunta->contestada == '1' && $pregunta->valor == '100' ? ' checked' : '' ?>/>
                                        <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_100"></label>
                                    </div>
                                </td>
                                <td class="p-1 text-center white_space_unset">
                                    <div class="icheck-material-warning">
                                        <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_75" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="75"<?= $pregunta->contestada == '1' && $pregunta->valor == '75' ? ' checked' : '' ?>/>
                                        <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_75"></label>
                                    </div>
                                </td>
                                <td class="p-1 text-center white_space_unset">
                                    <div class="icheck-material-warning">
                                        <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_50" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="50"<?= $pregunta->contestada == '1' && $pregunta->valor == '50' ? ' checked' : '' ?>/>
                                        <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_50"></label>
                                    </div>
                                </td>
                                <td class="p-1 text-center white_space_unset">
                                    <div class="icheck-material-warning">
                                        <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_25" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="25"<?= $pregunta->contestada == '1' && $pregunta->valor == '25' ? ' checked' : '' ?>/>
                                        <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_25"></label>
                                    </div>
                                </td>
                                <td class="p-1 text-center white_space_unset">
                                    <div class="icheck-material-warning">
                                        <input type="radio" id="radio_<?= $model->id ?>_<?= $pregunta->id ?>_0" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $pregunta->id ?>]" value="0"<?= $pregunta->contestada == '1' && $pregunta->valor == '0' ? ' checked' : '' ?>/>
                                        <label for="radio_<?= $model->id ?>_<?= $pregunta->id ?>_0"></label>
                                    </div>
                                </td>
                                <td class="p-1 text-left white_space_unset width_40_percent"><?= $pregunta->desfavorable ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <!-- </div> -->
            <div class="col-lg-12 text-right p-3">
                <button id="btn_guardar_<?= $model->id ?>" type="submit" class="btn btn-success" name="guardar"<?= $sin_contestar > 0 ? ' disabled' : '' ?>>Guardar</button>
            </div>
        </div>
    </div>
</div>