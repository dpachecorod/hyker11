<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/diagnostico/cuestionario.css');
$this->registerJsFile('@web/plantilla_2/plugins/alerts-boxes/js/sweetalert.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/diagnostico/cuestionario.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetSecciones = ListView::begin([
    'dataProvider' => $seccionesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_seccion',
    'viewParams' => [
        'id_diagnostico' => $diagnostico->id
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'summary' => 'Sección {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = $primeraSeccion->nombre;

$this->params['breadcrumbs'][] = 'Diagnóstico empresarial';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'diagnostico/instrucciones';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="row">
    <div class="col-lg-8">
            <h6>Progreso</h6>
        </div>
        <div class="col-lg-4 text-right">
            <h6 id="porcentaje_numerico"><?= round((($total_respuestas * 100) / $total_preguntas), 2) ?> %</h6>
        </div>
    </div>
</div>

<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
    <div class="">
        <div class="col-md-12">
            <div class="progress-wrapper">
                <div class="progress mb-4" style="height:15px;">
                    <div id="barra_progreso" class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:<?= round((($total_respuestas * 100) / $total_preguntas), 2) ?>%"></div>
                </div>
            </div>
        </div>

        <div id="contenedor_secciones" class="col-md-12">
            <?= $widgetSecciones->renderItems() ?>
        </div>

<div class="row">
    <div class="col-md-6 diagnostico_2btn">
          <div class="btn-group float-sm-left">
            <input type="hidden" id="total_preguntas" value="<?= $total_preguntas ?>">
            <a id="<?= (($total_respuestas * 100) / $total_preguntas) >= 100 ? 'btn_guardar_si' : 'btn_guardar' ?>" href="<?= (($total_respuestas * 100) / $total_preguntas) >= 100 ? Url::to(['diagnostico/resultado', 'id' => $diagnostico->id]) : 'javascript:void(0);' ?>" class="btn btn-success">Ver resultados</a>
          </div>
       </div>
<?php ActiveForm::end(); ?>

          <div class="col-md-6 text-right diagnostico_2btn">
            <form action="sig-seccion" method="post">
              <div class="btn-group float-sm-right mr-1">
                <button type="submit" class="btn btn-primary btn_diagn" name="sig-seccion-diagn" <?= ($total_preguntas - $total_respuestas) <= 0 ? 'enabled' : 'disabled' ?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
              </div>
            </form>
          </div>
</div>
        

    </div>
