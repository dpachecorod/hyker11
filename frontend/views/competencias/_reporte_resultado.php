<?php

use yii\helpers\Url;

use common\models\Competencias;
use common\models\Competidores;

$this->registerCssFile('@web/css/competencias/_area_resultado.css');

$session = Yii::$app->session;

$id_planeacion = 0;
$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
if($planeacion)
    $id_planeacion = $planeacion->id;

$competencias = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = '.$model->id.' AND descripcion != "" AND importancia != 0 AND eliminado = 0')->all();
$competidores = Competidores::find()->where('id_planeacion = '.$id_planeacion.' AND nombre NOT LIKE "" AND eliminado = 0')->all();

$clase_cliente = '';
$clase_empresa = '';
$clase_competencia = '';
if(count($competidores) == 0){
	$clase_cliente = 'col-sm-6';
	$clase_empresa = 'col-sm-6';
}

if(count($competidores) == 1){
	$clase_cliente = 'col-sm-4';
	$clase_empresa = 'col-sm-4';
	$clase_competencia = 'col-sm-4';
}

if(count($competidores) == 2){
	$clase_cliente = 'col-sm-3';
	$clase_empresa = 'col-sm-3';
	$clase_competencia = 'col-sm-3';
}

if(count($competidores) == 3){
	$clase_cliente = 'col-sm-2 offset-lg-1';
	$clase_empresa = 'col-sm-2';
	$clase_competencia = 'col-sm-2';
}

?>

<div class="row opt mx-2 fila_reporte">
	<div class="col-sm-4 p-position">
		<p class="parrafo"><b><?= substr($model->nombre, 0, 1) ?></b></p>
	</div>
	<div class="col-sm-8 text-center">
		<?php if($model->id == '1'){ ?>
			<div class="row text-center borde_superior">
				<b class="centrado_horizontal">Calificaciones</b>
			</div>
			<div class="row encabezado_calificar borde_superior borde_inferior">
				<div class="<?= $clase_cliente ?> centrado_verticala px-0">
					<p class="mb-0 encabezado_campos">Cliente</p>
				</div>

				<div class="<?= $clase_empresa ?> centrado_verticala px-0">
					<p class="mb-0 encabezado_campos">Tu empresa</p>
				</div>

				<?php foreach ($competidores as $competidor) { ?>
					<div class="<?= $clase_competencia ?> centrado_verticala px-0">
						<p class="mb-0 encabezado_campos"><?= $competidor->nombre ?></p>
					</div>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
</div>

<?php
  $cont = 0;
  foreach ($competencias as $key_competencia => $competencia) {
    $cont++; ?>
	<div class="row<?= $competencia->importancia > 3 ? ' font-weight-bold' : '' ?> opt mx-2 fila_reporte">
		<div class="col-sm-4">
			<div class="form-group mb-fila">
				<span class="campo_competencia">(<?= substr($model->nombre, 0, 1).($key_competencia + 1) ?>) <?= $competencia->descripcion ?></span>
			</div>
		</div>
		<div class="col-sm-8 text-center<?= $key_competencia == count($competencias) - 1 ? ' borde_inferior_punteado' : '' ?><?= $key_competencia == 0 && $model->id != 1 ? ' borde_superior_punteado' : '' ?>">
			<div class="row alto_total">
				<div class="<?= $clase_cliente ?><?= ' borde_izquierdo' ?>">
					<?= $competencia->importancia ?>
				</div>

				<div class="<?= $clase_empresa ?><?= count($competidores) > 0 ? ' borde_izquierdo' : '' ?>">
					<?= $competencia->cal_empresa ?>
				</div>

				<?php foreach ($competidores as $key_competidor => $competidor) { ?>
					<div class="<?= $clase_competencia ?><?= $key_competidor < count($competidores) - 1 ? ' borde_izquierdo' : '' ?>">
						<?= $competencia->{'cal_com_'.$competidor->orden} ?>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
<?php
  } ?>
