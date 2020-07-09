<?php

use yii\helpers\Url;

use common\models\Competencias;

$session = Yii::$app->session;

$id_planeacion = 0;
$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
if($planeacion)
    $id_planeacion = $planeacion->id;

$competencias = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = '.$model->id.' AND eliminado = 0')->all();

?>

<div class="row mb-4 mt-4">
	<div class="col-lg-8">
		<p class="parrafo text-justify"><button type="button" class="btn btn-sm btn-circle btn-success btn_nueva_fila" data-id_area="<?= $model->id ?>" data-nombre="<?= strtolower($model->nombre) ?>"><i class="zmdi zmdi-plus"></i></button> <b><?= $model->nombre ?>: </b><?= $model->descripcion ?></p>
	</div>
	<div class="col-lg-4 text-center">
		<?php if($model->id == '1'){ ?>
			<b>Califique nivel de importancia</b>
		<?php } ?>
		<div class="row mt-2 encabezado_calificar">
			<div class="col-lg-3">
				1
			</div>

			<div class="col-lg-3">
				2
			</div>

			<div class="col-lg-3">
				4
			</div>

			<div class="col-lg-3">
				5
			</div>
		</div>
	</div>
</div>

<div id="contenedor_respuestas_<?= $model->id ?>">
	<?php foreach ($competencias as $key_competencia => $competencia) { ?>
		<div id="fila_<?= $competencia->id ?>" class="row">
			<div class="col-lg-8">
				<div class="form-group">
					<div class="input-group">
		                <div class="input-group-prepend">
	                  		<button class="btn btn-danger" type="button" onclick="eliminarFila(<?= $competencia->id ?>);"><i class="fa fa-times"></i></button>
		                </div>
	              		<input type="text" class="form-control" name="competencia[<?= $model->id ?>][<?= $competencia->id ?>]" value="<?= $competencia->descripcion ?>">
	              	</div>
				</div>
			</div>
			<div class="col-lg-4 text-center">
				<div class="row mt-2 encabezado_calificar">
					<div class="col-lg-3">
						<div class="icheck-material-warning">
				            <input type="radio" id="radio_<?= $model->id ?>_1_<?= $competencia->id ?>" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>]" value="1" <?= $competencia->importancia == '1' ? 'checked' : '' ?>/>
				            <label for="radio_<?= $model->id ?>_1_<?= $competencia->id ?>"></label>
				        </div>
					</div>

					<div class="col-lg-3">
						<div class="icheck-material-warning">
				            <input type="radio" id="radio_<?= $model->id ?>_2_<?= $competencia->id ?>" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>]" value="2" <?= $competencia->importancia == '2' ? 'checked' : '' ?>/>
				            <label for="radio_<?= $model->id ?>_2_<?= $competencia->id ?>"></label>
				        </div>
					</div>

					<div class="col-lg-3">
						<div class="icheck-material-warning">
				            <input type="radio" id="radio_<?= $model->id ?>_4_<?= $competencia->id ?>" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>]" value="4" <?= $competencia->importancia == '4' ? 'checked' : '' ?>/>
				            <label for="radio_<?= $model->id ?>_4_<?= $competencia->id ?>"></label>
				        </div>
					</div>

					<div class="col-lg-3">
						<div class="icheck-material-warning">
				            <input type="radio" id="radio_<?= $model->id ?>_5_<?= $competencia->id ?>" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>]" value="5" <?= $competencia->importancia == '5' ? 'checked' : '' ?>/>
				            <label for="radio_<?= $model->id ?>_5_<?= $competencia->id ?>"></label>
				        </div>
					</div>
				</div>
			</div>
		</div>
	<?php } ?>
</div>