<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td>
		<input type="hidden" name="id_objetivo[]" class="id_objetivo_hidden" value="<?= $model->id ?>">
		<div class="row">
			<div class="col-md-2 row">
				<div class="col-md-12">
					<label class="id_objetivo contenedor_id_objetivo text-center"><?= $model->obtenerIdObjetivo() ?></label>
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

		<div class="row mt-2<?= $planeacion->visibilidad_objetivos == '0' ? '' : ' d-none' ?>" id="contenedor_total_iniciativas_<?= $model->id ?>">
			<div class="col-md-12 text-center">
				<div class="row">
					<div class="col-md-1">
						<label class="form-control-label">No.</label>
					</div>
					<div class="col-md-6">
						<label class="form-control-label">Iniciativa <button id="btn_nueva_iniciativa_<?= $model->id ?>" type="button" class="btn btn-sm btn-circle-small btn-circle btn-success p-0 fuente_pregunta_duda btn_agregar_iniciativa"><i class="zmdi zmdi-plus"></i></button></label>
					</div>
					<div class="col-md-5">
						<label class="form-control-label">Responsable</label>
					</div>
				</div>
			</div>
			<div class="col-md-12" id="contenedor_iniciativas_<?= $model->id ?>">
				<?php foreach ($model->obtenerIniciativas() as $key_iniciativa => $iniciativa) { ?>
					<div class="row mt-3" id="contenedor_iniciativa_<?= $iniciativa->id ?>">
						<input type="hidden" name="id_iniciativa[<?= $model->id ?>][]" value="<?= $iniciativa->id ?>" class="id_iniciativa">
						<div class="col-md-1 text-center">
							<p class="campo_id_iniciativa">
								<button type="button" class="btn btn-sm btn-circle-small btn-circle btn-primary p-0 fuente_pregunta_duda btn_borrar_iniciativa" data-id="<?= $iniciativa->id ?>" data-num="<?= $key_iniciativa + 1 ?>"><?= $key_iniciativa + 1 ?></button>
							</p>
						</div>
						<div class="col-md-6">
							<textarea class="form-control" name="iniciativa[<?= $model->id ?>][]"><?= $iniciativa->nombre ?></textarea>
						</div>
						<div class="col-md-5">
							<select class="form-control" name="id_responsable[<?= $model->id ?>][]">
								<option value="0"<?= $iniciativa->id_responsable == '0' ? ' selected' : '' ?>>Selecciona...</option>
								<?php foreach ($usuarios as $usuario) { ?>
									<option value="<?= $usuario->id ?>"<?= $iniciativa->id_responsable == $usuario->id ? ' selected' : '' ?>><?= $usuario->nombre.' '.$usuario->apellido ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="offset-md-1 col-md-11 mt-2">
	                 		<div class="input-group">
		                  		<input type="text" class="form-control datepicker_inicio" name="fecha_inicio[<?= $model->id ?>][]" autocomplete="off" value="<?= $iniciativa->fecha_inicio ?>" />
		                  		<div class="input-group-prepend bg-warning">
		                   			<span class="input-group-text">hasta</span>
		                  		</div>
		                  		<input type="text" class="form-control datepicker_fin" name="fecha_fin[<?= $model->id ?>][]" autocomplete="off" value="<?= $iniciativa->fecha_fin ?>" />
		                 	</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
</td>

<td class="fondo_blanco">
	<div class="row">
		<div class="form-group col-md-12">
			<label class="form-control-label">Responsable</label>
			<select class="form-control" name="responsable[]" id="responsable_<?= $model->id ?>">
				<option value="0"<?= $model->id_responsable == '0' ? ' selected' : '' ?>>Selecciona...</option>
				<?php foreach ($usuarios as $usuario) { ?>
					<option value="<?= $usuario->id ?>"<?= $model->id_responsable == $usuario->id ? ' selected' : '' ?>><?= $usuario->nombre.' '.$usuario->apellido ?></option>
				<?php } ?>
			</select>
		</div>

		<div class="form-group col-md-12">
			<label class="form-control-label">Tipo</label>
			<select class="form-control" name="tipo_indicador[]" id="tipo_indicador_<?= $model->id ?>">
				<option value="0"<?= $model->tipo_indicador == '0' ? ' selected' : '' ?>>Selecciona...</option>
				<option value="3"<?= $model->tipo_indicador == '3' ? ' selected' : '' ?>>Decisión</option>
				<option value="1"<?= $model->tipo_indicador == '1' ? ' selected' : '' ?>>Númerico</option>
				<option value="2"<?= $model->tipo_indicador == '2' ? ' selected' : '' ?>>Porcentual</option>
			</select>
		</div>

		<div class="form-group col-md-12">
			<label class="form-control-label">Indicador</label>
			<textarea class="form-control" rows="2" name="indicador[]" id="indicador_<?= $model->id ?>"><?= $model->indicador ?></textarea>
		</div>

		<div id="contenedor_comentarios_<?= $model->id ?>" class="form-group col-md-12<?= $planeacion->visibilidad_objetivos == '0' ? '' : ' d-none' ?>">
			<label class="form-control-label">Fórmula del indicador</label>
			<textarea class="form-control" rows="2" name="comentarios_indicador[]" id="comentarios_indicador_<?= $model->id ?>"><?= $model->comentarios_indicador ?></textarea>
		</div>
	</div>
</td>
<td class="fondo_blanco">
	<div class="row">
		<div id="contenedor_meta_<?= $model->id ?>" class="form-group col-md-<?= $planeacion->visibilidad_objetivos == '0' ? '12' : '6' ?>">
			<label class="form-control-label">Meta global</label>
			<input type="text" class="form-control" name="meta_global[]" id="meta_global_<?= $model->id ?>" value="<?= $model->meta_global ?>">
		</div>

		<div id="contenedor_duracion_<?= $model->id ?>" class="form-group col-md-<?= $planeacion->visibilidad_objetivos == '0' ? '12' : '6' ?>">
			<label class="form-control-label">Duración (meses)</label>
			<input type="number" class="form-control duracion_objetivo" name="duracion[]" id="duracion_<?= $model->id ?>" min="0" max="<?= count($planeacion_meses) ?>" value="<?= $model->duracion ?>">
		</div>
	</div>
</td>

<!-- Meses -->
<?php
	$meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
	foreach ($planeacion_meses as $planeacion_mes) { ?>
		<td class="fondo_blanco">
			<div class="form-group text-center">
				<button id="btn_configurar_semaforo_<?= $model->id ?>_<?= $planeacion_mes->id ?>" data-ano="<?= $planeacion_mes->ano ?>" data-mes="<?= $planeacion_mes->mes ?>" class="btn btn-warning btn_configurar_semaforo semaforo_<?= $model->id ?>" type="button"><i class="fa fa-cogs"></i></button>
			</div>
		</td>
<?php
	}
?>

<td class="fondo_blanco">
	<div class="form-group text-center">
		<button id="btn_configurar_semaforo_<?= $model->id ?>_0" data-ano="0" data-mes="0" class="btn btn-warning btn_configurar_semaforo semaforo_<?= $model->id ?>" type="button"><i class="fa fa-cogs"></i></button>
	</div>
</td>
