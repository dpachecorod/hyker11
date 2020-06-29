<?php

use yii\helpers\Url;

use common\models\Competencias;
use common\models\Competidores;

$session = Yii::$app->session;

$id_planeacion = 0;
$planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
if($planeacion)
    $id_planeacion = $planeacion->id;

$competencias = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = '.$model->id.' AND descripcion != "" AND importancia != 0 AND eliminado = 0')->all();
$competidores = Competidores::find()->where('id_planeacion = '.$id_planeacion.' AND eliminado = 0')->all();

?>

<div class="row mb-4 mt-4">
	<div class="col-lg-5">
		<p class="parrafo text-center"><b><?= $model->nombre ?></b></p>
	</div>
	<div class="col-lg-7 text-center">
		<?php if($model->id == '1'){ ?>
			<b>Califique a sus competidores</b>
			<div class="row mt-2 encabezado_calificar">
				<?php foreach ($competidores as $competidor) { ?>
					<div class="col-lg-4">
						<input type="text" class="form-control" name="competidores[]" value="<?= $competidor->nombre ?>" placeholder="Competidor <?= $competidor->orden ?>" />
						<input type="hidden" name="id_competidores[]" value="<?= $competidor->id ?>" />
					</div>
				<?php } ?>
			</div>
		<?php } ?>
		<div class="row mt-2 encabezado_calificar">
			<div class="col-lg-1">
				1
			</div>

			<div class="col-lg-1">
				2
			</div>

			<div class="col-lg-1">
				4
			</div>

			<div class="col-lg-1 borde_divisor">
				5
			</div>

			<div class="col-lg-1">
				1
			</div>

			<div class="col-lg-1">
				2
			</div>

			<div class="col-lg-1">
				4
			</div>

			<div class="col-lg-1 borde_divisor">
				5
			</div>

			<div class="col-lg-1">
				1
			</div>

			<div class="col-lg-1">
				2
			</div>

			<div class="col-lg-1">
				4
			</div>

			<div class="col-lg-1">
				5
			</div>
		</div>
	</div>
</div>

<?php foreach ($competencias as $key_competencia => $competencia) { ?>
	<div class="row">
		<div class="col-lg-5">
			<div class="form-group">
				<span><?= $competencia->descripcion ?></span>
			</div>
		</div>
		<div class="col-lg-7 text-center">
			<div class="row mt-2 encabezado_calificar">
				<!-- Competencia 1 -->

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_1" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][1]" value="1" <?= $competencia->cal_com_1 == '1' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_1"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_1" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][1]" value="2" <?= $competencia->cal_com_1 == '2' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_1"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_1" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][1]" value="4" <?= $competencia->cal_com_1 == '4' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_1"></label>
			        </div>
				</div>

				<div class="col-lg-1 borde_divisor">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_1" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][1]" value="5" <?= $competencia->cal_com_1 == '5' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_1"></label>
			        </div>
				</div>

				<!-- Competencia 2 -->

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_2" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][2]" value="1" <?= $competencia->cal_com_2 == '1' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_2"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_2" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][2]" value="2" <?= $competencia->cal_com_2 == '2' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_2"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_2" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][2]" value="4" <?= $competencia->cal_com_2 == '4' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_2"></label>
			        </div>
				</div>

				<div class="col-lg-1 borde_divisor">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_2" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][2]" value="5" <?= $competencia->cal_com_2 == '5' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_2"></label>
			        </div>
				</div>

				<!-- Competencia 3 -->

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_3" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][3]" value="1" <?= $competencia->cal_com_3 == '1' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_1_<?= $competencia->id ?>_3"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_3" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][3]" value="2" <?= $competencia->cal_com_3 == '2' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_2_<?= $competencia->id ?>_3"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_3" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][3]" value="4" <?= $competencia->cal_com_3 == '4' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_4_<?= $competencia->id ?>_3"></label>
			        </div>
				</div>

				<div class="col-lg-1">
					<div class="icheck-material-warning">
			            <input type="radio" id="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_3" class="radio_pregunta radio_<?= $model->id ?>" name="valor[<?= $model->id ?>][<?= $competencia->id ?>][3]" value="5" <?= $competencia->cal_com_3 == '5' ? 'checked' : '' ?>/>
			            <label for="radio_<?= $model->id ?>_5_<?= $competencia->id ?>_3"></label>
			        </div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>