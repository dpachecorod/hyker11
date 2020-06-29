<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/seguimiento/resumen_seguimiento.css');

$this->registerJsFile('@web/js/seguimiento/resumen_resultados.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Objetivos estratégicos';
//
// $this->params['breadcrumbs'][] = 'Resultados clave';
// $this->params['breadcrumbs'][] = 'Resúmen';
//
// $this->params['ruta_breadcrumbs'][] = 'seguimiento/seguimiento';
// $this->params['ruta_breadcrumbs'][] = '';
//
//
// $this->params['opciones'][] = 'Resultados Clave';
// $this->params['ruta_opciones'][] = 'seguimiento/seguimiento';
// $this->params['id_opciones'][] = '';
// $this->params['icono_opciones'][] = 'fa fa-check-square-o';

?>
<div class="card mb-0 main_row">
    <div class="card-header">
        <div class="card-title row mb-0">
            <div class="col-md-9">Detalle por usuario</div>
            <div class="col-md-3">
                <select class="form-control" id="select_usuarios">
                    <option value="0">Resumen general</option>
                    <?php foreach ($usuarios as $usuario) { ?>
                        <option value="<?= $usuario->id ?>"><?= $usuario->nombre.' '.$usuario->apellido ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-12 form-group text-center">
  				<label class="form-control-label label_boton">Porcentaje respecto a resultados:  <span id="porcentaje_numero" class="espacio_porcentaje"> 0.00%</span></label>

  				<div class="progress-wrapper">
  				   	<div class="progress mb-4" style="height:7px;">
  						<div id="pb_obj" class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:0.00%"></div>
  				   	</div>
  			  	</div>
  			</div>
        </div>
    </div>
</div>
<div class="table-responsive borde_marcado">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th scope="col" class="col_15"># de objetivo</th>
                <th scope="col" class="col_40">Resultado</th>
                <th scope="col" class="col_15">Responsable de resultado</th>
                <th scope="col" class="col_20">Semana año</th>
                <th scope="col" class="col_10">Estatus</th>
            </tr>
        </thead>
        <tbody id="contenedor_resumen">

        </tbody>
    </table>
</div>
