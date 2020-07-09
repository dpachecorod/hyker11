<?php

use yii\helpers\Url;

$session = Yii::$app->session;
$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
$id_usuario = \Yii::$app->user->getIdentity()->id;

?>

<?php if ($model->obtenerIniciativas()){ ?>
	<td>
		<div class="obj_col">
			<input type="hidden" class="id_objetivo_hidden" value="<?= $model->id ?>">
			<div class="row">
				<div class="col-md-2 row">
					<div class="col-md-12">
						<label class="id_objetivo contenedor_id_objetivo text-center"><?= $model->obtenerIdObjetivo(); ?></label>
					</div>
				</div>

				<div class="form-group col-md-4">
					<label class="form-control-label">Objetivo</label>
					<p class="campo_objetivo"><?= $model->objetivo ?></p>
				</div>

				<div class="form-group col-md-6">
					<label class="form-control-label">Definición</label>
					<p class="campo_definicion"><?= $model->definicion ?></p>
				</div>
			</div>

			<!-- **********************AÑADÍ CÓDIGO DESDE AQUÍ-***************************  -->
			<div class="row" id="contenedor_iniciativas_calendario" <?= $tipo_usuario == 3 ? 'hidden' : '' ?>>
				<div class="col-md-12 text-center">
					<div class="row">
						<div class="col-md-1">
							<label class="form-control-label">No.</label>
						</div>
						<div class="col-md-11">
							<label class="form-control-label">Iniciativa</label>
						</div>
					</div>
				</div>
				<div class="col-md-12" id="contenedor_iniciativas_calendario_datos">
					<?php foreach ($model->obtenerIniciativas() as $key_iniciativa => $iniciativa) { ?>
						<div class="row mt-3" id="contenedor_iniciativa_<?= $iniciativa->id ?>">
							<input type="hidden" name="id_iniciativa[<?= $model->id ?>][]" value="<?= $iniciativa->id ?>" class="id_iniciativa">
							<div class="col-md-1 text-center">
								<p class="campo_id_iniciativa">
									<button type="button" class="btn btn-sm btn-circle-small btn-circle btn-primary" <?= 'disabled' ?>><?= $key_iniciativa + 1 ?></button>
								</p>
							</div>
							<div class="col-md-11">
								<label><?= $iniciativa->nombre ?></label>
							</div>
							<div class="offset-md-1 col-md-11 mt-2">
									<div class="row">
										<div class="col-md-4">
											<label><?= $iniciativa->fecha_inicio ?></label>
										</div>
										<div class="col-md-4">
											<div class="input-group-prepend bg-warning-seguimiento">
												<span class="input-group-text">hasta</span>
											</div>
										</div>
										<div class="col-md-4">
											<label><?= $iniciativa->fecha_fin ?></label>
										</div>
									</div>
							</div>
						</div>
					<?php } ?>

				</div>
			</div>
			<!-- **********************HASTA AQUÍ-***************************  -->
		</div>
	</td>

	<td class="fondo_blanco">
		<div class="row">
			<div class="form-group col-md-12 mb-0">
				<p class="letra_reducida campo_romper"><b>Responsable:</b> <?= $model->obtenerResponsable() ?></p>
			</div>

			<div class="form-group col-md-12 mb-0">
				<p class="letra_reducida campo_romper"><b>Tipo:</b> <?= $model->tipo_indicador == '1' ? 'Númerico' : ($model->tipo_indicador == '2' ? 'Porcentual' : 'Decisión') ?></p>
			</div>

			<div class="form-group col-md-12 mb-0">
				<p class="letra_reducida campo_romper"><b>Indicador:</b> <?= $model->indicador ?></p>
			</div>

			<div class="form-group col-md-12 mb-0">
				<p class="letra_reducida campo_romper"><b>Fórmula del indicador:</b> <?= $model->comentarios_indicador ?></p>
			</div>
		</div>
	</td>
	<td class="fondo_blanco">
		<div class="row">
			<div class="form-group col-md-12">
				<label class="form-control-label"></label>
				<p class="letra_reducida"><b>Meta global:</b> <?= $model->meta_global ?></p>
			</div>

			<div class="form-group col-md-12">
				<p class="letra_reducida"><b>Duración (meses)</b> <?= $model->duracion ?></p>
			</div>
		</div>
	</td>
<?php } else { ?>
	<td>No hay iniciativas registradas</td>
	<td></td>
	<td></td>
<?php } ?>




<!-- Meses -->
<?php
	$meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

	if ($tipo_usuario != 1 && $model->id_responsable == $id_usuario) {
		$iniciativas = $model->obtenerIniciativas();
		foreach ($iniciativas as $key => $value) {
			if ($value->id_responsable == $id_usuario) {
				?>
				<input class="bandera_<?= $id_usuario ?>" type="hidden" name="" >
				<?php
			}
		}
 }

	foreach ($planeacion_meses as $key_planeacion => $planeacion_mes) {
		if(($key_planeacion + 1) <= $model->duracion){
			if($model->obtenerAplica($planeacion_mes->id)){
				if ($model->obtenerIniciativas()) { ?>
				<td class="<?= $model->obtenerDisponibilidad($planeacion_mes->mes, $planeacion_mes->ano) ? 'fondo_blanco' : 'fondo_bloqueado' ?> <?= $model->obtenerStatusValor($planeacion_mes->id) ?>">
					<div class="form-group">
						<?php if($model->tipo_indicador != '3'){ ?>
							<input type="text" class="form-control prueba" value="<?= $model->obtenerValor($planeacion_mes->id) ?>" name="valor[<?= $model->id ?>][<?= $planeacion_mes->id ?>]"  <?= $model->obtenerDisponibilidad($planeacion_mes->mes, $planeacion_mes->ano) ? '' : ' disabled' ?> <?= $tipo_usuario == 1 ? '' : ($model->id_responsable == $id_usuario ? '' : 'disabled') ?>>
						<?php }else{ ?>
							<select class="form-control" name="valor[<?= $model->id ?>][<?= $planeacion_mes->id ?>]"<?= $model->obtenerDisponibilidad($planeacion_mes->mes, $planeacion_mes->ano) ? '' : ' disabled' ?> <?= $tipo_usuario == 1 ? '' : ($model->id_responsable == $id_usuario ? '' : 'disabled') ?>>
								<option value="0"<?= $model->obtenerValor($planeacion_mes->id) == '0' ? ' selected' : '' ?>>-</option>
								<option value="1"<?= $model->obtenerValor($planeacion_mes->id) == '1' ? ' selected' : '' ?>>Si</option>
								<option value="2"<?= $model->obtenerValor($planeacion_mes->id) == '2' ? ' selected' : '' ?>>No</option>
							</select>
						<?php } ?>
					</div>
				</td>
		<?php } else { ?>
			<td></td>
		<?php	}
				}else{ ?>
				<td></td>
		<?php } ?>
	<?php }else{ ?>
			<td></td>
	<?php } ?>
<?php
	}

	if ($model->obtenerIniciativas()) { ?>
		<td class="fondo_blanco <?= $model->obtenerStatusValor('0') ?>" <?= $model->obtenerIniciativas() ? '' : 'hidden' ?>>
			<div class="form-group">
				<?php if($model->tipo_indicador != '3'){ ?>
					<input type="text" class="form-control" value="<?= number_format(floatval($model->obtenerValor('0')), 2) ?>" name="total[<?= $model->id ?>]" id="total_<?= $model->id ?>"<?= $model->obtenerOrigen() != '0' ? ' disabled' : '' ?> <?= $tipo_usuario == 1 ? '' : ($model->id_responsable == $id_usuario ? '' : 'disabled') ?>>
				<?php }else{ ?>
					<select class="form-control" name="total[<?= $model->id ?>]" id="total_<?= $model->id ?>"<?= $model->obtenerOrigen() != '0' ? ' disabled' : '' ?> <?= $tipo_usuario == 1 ? '' : ($model->id_responsable == $id_usuario ? '' : 'disabled') ?>>
						<option value="0"<?= $model->obtenerValor('0') == '0' ? ' selected' : '' ?>>-</option>
						<option value="1"<?= $model->obtenerValor('0') == '1' ? ' selected' : '' ?>>Si</option>
						<option value="2"<?= $model->obtenerValor('0') == '2' ? ' selected' : '' ?>>No</option>
					</select>
				<?php } ?>
			</div>
		</td>
<?php	} else { ?>
			<td></td>
<?php } ?>
