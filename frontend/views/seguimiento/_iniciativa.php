<?php

use yii\helpers\Url;

use common\models\ResultadosIniciativas;

$session = Yii::$app->session;

$fecha_inicio = $model->fecha_inicio;
$fecha_fin = $model->fecha_fin;

$fecha_inicio_seg = strtotime($fecha_inicio.' 00:00:00');
$fecha_fin_seg = strtotime($fecha_fin.' 23:59:59');

$diferencia_segundos = $fecha_fin_seg - $fecha_inicio_seg;

$total_semanas = round($diferencia_segundos / (60 * 60 * 24 * 7));

$numero_semana_actual = date('W');

$resultados_totales = ResultadosIniciativas::find()->where('id_iniciativa = '.$model->id.' AND eliminado = 0')->all();

$clase_disabled = ' disabled';
if($model->id_responsable == \Yii::$app->user->getIdentity()->id || \Yii::$app->user->getIdentity()->id_tipo_cliente == 1){
	$clase_disabled = '';
}

$fecha_modal = '';

?>
<input type="hidden" id="total_semanas_<?= $model->id ?>" value="<?= $total_semanas ?>">
<input type="hidden" id="fecha_inicio_<?= $model->id ?>" value="<?= $fecha_inicio ?>">

<div class="card">
	<div class="card-header">
		<div class="card-title mb-0"><label class="contenedor_id_objetivo text-center"><?= $model->obtenerObjetivo()->obtenerIdObjetivo() ?></label><?= $model->nombre == '' ? 'Iniciativa sin nombre' : $model->nombre ?></div>
	</div>
	<div class="card-body pt-0">
		<div class="row">
			<div class="col-md-4 form-group">
				<label class="form-control-label">Resultados <?php if($model->id_responsable == \Yii::$app->user->getIdentity()->id || \Yii::$app->user->getIdentity()->id_tipo_cliente == 1){ ?><button id="btn_nuevo_resultado_<?= $model->id ?>" type="button" class="btn btn-sm btn-circle-small btn-circle btn-success p-0 fuente_pregunta_duda btn_agregar_resultado"><i class="zmdi zmdi-plus"></i></button><?php } ?></label>
			</div>
			<div class="col-md-8 form-group text-center mb-0">
				<label class="form-control-label label_boton"><?= $model->obtenerPeriodo() ?><span class="espacio_porcentaje"><?= $model->obtenerPorcentaje() ?>%</span></label>

				<div class="progress-wrapper">
				   	<div class="progress mb-4" style="height:5px;">
						<div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:<?= $model->obtenerPorcentaje() ?>%"></div>
				   	</div>
			  	</div>
			</div>
		</div>

		<div class="row sem_resp">
			<div id="contenedor_resultados_<?= $model->id ?>" class="col-md-4 contenedor_resultados sem_resp">
				<?php foreach ($resultados_totales as $key_resultado => $resultado) { ?>
					<div class="row " id="contenedor_resultado_<?= $resultado->id ?>">
						<div class="col-md-12 form-group">
							<div class="form-group float-sm-left">
								<label class="form-control-label label_boton">Resultado <?= $key_resultado + 1 ?> </label>
							</div>
							<div class="form-group float-sm-right">
								<?php if($model->id_responsable == \Yii::$app->user->getIdentity()->id || \Yii::$app->user->getIdentity()->id_tipo_cliente == 1){ ?>
									<button id="btn_borrar_resultado_<?= $resultado->id ?>" type="button" class="btn btn-sm btn-circle-small btn-circle btn-danger p-0 btn_borrar_resultado"><i class="fa fa-trash"></i></button>
								<?php } ?>
							</div>
							<textarea class="form-control" rows="2" name="nombre_resultado[<?= $resultado->id ?>]" id="nombre_resultado_<?= $resultado->id ?>"<?= $clase_disabled ?><?= $resultado->obtenerDisponibilidadSemana() || $resultado->fecha == '0000-00-00' ? '' : ' disableda' ?>><?= $resultado->nombre ?></textarea>
						</div>
						<div class="col-md-6 form-group">
							<label class="form-control-label">Semana</label>
							<select class="form-control" name="semana_resultado[<?= $resultado->id ?>]" id="semana_resultado_<?= $resultado->id ?>"<?= $clase_disabled ?><?= $resultado->obtenerDisponibilidadSemana() || $resultado->fecha == '0000-00-00' ? '' : ' disableda' ?>>
								<option value="0"<?= $resultado->obtenerSemana() == '' ? ' selected' : '' ?>>Selecciona...</option>
								<?php for ($num_semana = 1; $num_semana <= $total_semanas; $num_semana++) {
									$fecha_para_semana = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($num_semana - 1));
								?>
									<option value="<?= $num_semana ?>"<?= $resultado->obtenerSemana() == gmdate('W-Y', $fecha_para_semana) ? ' selected' : '' ?>><?= ltrim(gmdate('W-Y', $fecha_para_semana), '0') ?></option>
								<?php } ?>
							</select>
						</div>

						<div class="col-md-6 form-group">
							<label class="form-control-label">Responsable</label>
							<select class="form-control" name="id_responsable_resultado[<?= $resultado->id ?>]" id="id_responsable_resultado_<?= $resultado->id ?>"<?= $clase_disabled ?><?= $resultado->obtenerDisponibilidadSemana() || $resultado->fecha == '0000-00-00' ? '' : ' disableda' ?>>
								<option value="0"<?= $resultado->id_responsable == '0' ? ' selected' : '' ?>>Selecciona...</option>
								<?php foreach ($usuarios as $usuario) { ?>
									<option value="<?= $usuario->id ?>"<?= $resultado->id_responsable == $usuario->id ? ' selected' : '' ?>><?= $usuario->nombre.' '.$usuario->apellido ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
				<?php } ?>
			</div>

			<div class="col-md-8 bg-white p-0 sem_resp">
				<div class="table-responsive tabla_resultados">
					<table class="table table-hover">
						<thead>
							<tr>
								<?php

								//Formato para fecha de test
				        $meses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

								// Se tiene conocimiento de la fecha de inicio de la iniciativa, se revisa el día que inicia y se calcula cuantos
								// días de diferencia tiene contra el domingo (inicio de semana), de esta forma se hace el cálculo para los días
								// de cada semana.
								for ($semana = 1; $semana <= $total_semanas; $semana++) {
									$fecha_para_semana = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
									$fi_ff = gmdate('D', strtotime($model->fecha_inicio) + ((60 * 60 * 24 * 7) * ($semana - 1)));

									switch ($fi_ff) {
										case 'Mon':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -1 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +5 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Tue':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -2 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +4 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Wen':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -3 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +3 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Thu':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -4 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +2 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Fri':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -5 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +1 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Sat':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio.' -6 day') + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio)  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
										case 'Sun':
											$fi_ff = gmdate('d-m', strtotime($model->fecha_inicio) + ((60 * 60 * 24 * 7) * ($semana - 1)));
											$fi_ff = $fi_ff.' al '.gmdate('d-m', strtotime($model->fecha_inicio.' +6 day')  + ((60 * 60 * 24 * 7) * ($semana - 1)));
											break;
									}

									// Se cambia el número del mes por el nombre del mes en Español, alojado en el array "meses".
									$fecha_sep = explode(' ', $fi_ff);
			            $fecha_mes1 = explode('-', $fecha_sep[0]);
									$fecha_mes2 = explode('-', $fecha_sep[2]);
									$fi_ff = $fecha_mes1[0].'-'.$meses[($fecha_mes1[1]) - 1];
									$fi_ff = $fi_ff.' al '.$fecha_mes2[0].'-'.$meses[($fecha_mes2[1]) - 1];


									$fecha = explode('-',gmdate('W-Y', $fecha_para_semana));
									if($fecha[0] == 01 ){
										$fecha_para_semana = strtotime($model->fecha_inicio.' +6 day 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
									} else {
										$fecha_para_semana = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
									}

								?>
									<th scope="col"<?= $model->identificarSemana() == gmdate('W-Y', $fecha_para_semana) ? ' class="semana_actual"' : '' ?> data-toggle="tooltip" data-placement="top" title='<?= $fi_ff ?>'>
										Semana <?= ltrim(gmdate('W-Y', $fecha_para_semana), '0') ?>
									</th>
								<?php } ?>
							</tr>
						</thead>
						<tbody>
							<?php for($semana = 1; $semana <= $total_semanas; $semana++) {
								$fecha_inicio_resultado = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
								$fecha_fin_resultado = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1)) + (60 * 60 * 24 * 6);
								$resultados = ResultadosIniciativas::find()->where('id_iniciativa = '.$model->id.' AND fecha >= "'.gmdate('Y-m-d', $fecha_inicio_resultado).'" AND fecha <= "'.gmdate('Y-m-d', $fecha_fin_resultado).'" AND eliminado = 0')->all();

								$fecha_para_semana = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
								$fecha = explode('-',gmdate('W-Y', $fecha_para_semana));
								if($fecha[0] == 01 ){
									$fecha_para_semana = strtotime($model->fecha_inicio.' +6 day 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
								} else {
									$fecha_para_semana = strtotime($model->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($semana - 1));
								}

								if(count($resultados) > 0){ ?>
									<td<?= $model->identificarSemana() == gmdate('W-Y', $fecha_inicio_resultado) ? ' class="semana_actual"' : '' ?>>
										<?php
										foreach ($resultados as $resultado) { ?>
											<div class="contenedor_resultado_chequeo" id="contenedor_resultado_chequeo_<?= $resultado->id ?>">
												<span class="titulo_responsable campo_romper"><?= $resultado->obtenerResponsable() ?></span>
												<span class="contenido_resultado campo_romper"><?= $resultado->nombre ?></span>
												<div class="icheck-material-primary check_estatus text-center">
													<input type="checkbox" name="resultado_chequeo[<?= $resultado->id ?>]" id="resultado_chequeo_<?= $resultado->id ?>" value="<?= $resultado->id ?>" <?= ($resultado->id_responsable == \Yii::$app->user->getIdentity()->id || \Yii::$app->user->getIdentity()->id_tipo_cliente == 1 || $model->id_responsable == \Yii::$app->user->getIdentity()->id) ? 'enabled' : ' disabled' ?> <?= $resultado->resultado == '1' ? ' checked' : '' ?>/>
													<label for="resultado_chequeo_<?= $resultado->id ?>"></label>
													<button type="button" class="btn btn-primary btn-archivos" onclick="archivos_modal('<?= $resultado->obtenerResponsable() ?>','<?= $resultado->nombre ?>','<?= $resultado->id ?>')" id="btn_archivos_<?= $resultado->id?>" >
														<input type="hidden" id="resultado_obs_<?= $resultado->id ?>" value="<?= $resultado->observacion ?>">
														<input type="hidden" id="fecha_modal_<?= $resultado->id ?>" value="Semana <?= ltrim(gmdate('W-Y', $fecha_para_semana), '0') ?>">
														<input type="hidden" id="eF_<?= $resultado->id ?>" value='<?= json_encode($resultado->getExistingFiles()) ?>'>
													  <i class="icon-note icons i-arch"></i>
													</button>
												</div>
											</div>
										<?php } ?>
									</td>
								<?php }else{ ?>
									<td<?= $model->identificarSemana() == gmdate('W-Y', $fecha_inicio_resultado) ? ' class="semana_actual"' : '' ?>></td>
								<?php }
							} ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
