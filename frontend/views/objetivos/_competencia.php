<?php

use yii\helpers\Url;

use common\models\AreasCanvas;
use common\models\PerspectivasAnalisis;

$session = Yii::$app->session;

$tipo = '';
switch ($model->tipo) {
	case '1':
		$tipo = 'Petición';
		break;

	case '2':
		$tipo = 'Queja';
		break;

	case '3':
		$tipo = 'Reclamo';
		break;

	case '4':
		$tipo = 'Sugerencia';
		break;
}

$opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->all();       
$opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->all();

?>

<td class="white_space_unset"><?= $tipo ?></td>
<td class="white_space_unset"><?= $model->descripcion ?></td>
<td class="white_space_unset">
	<div class="icheck-material-primary">
		<input type="checkbox" id="competencia_<?= $model->id ?>" name="competencias[]" class="check_competencia" value="<?= $model->id ?>" <?= $model->seleccionadaObjetivos() ? ' checked' : '' ?>/>
		<label for="competencia_<?= $model->id ?>"></label>
	</div>
</td>
<td class="white_space_unset columna_canvas">
	<?php if($model->seleccionadaObjetivos()){ ?>
		<select class="form-control single-select" name="id_canvas[]" style="width: 125px;">';
			<option value="0">Selecciona...</option>
			<?php foreach ($opciones_canvas as $opcion_canvas) {
				$selected = '';
				if($opcion_canvas->id == $model->obtenerIdAreaCanvas())
					$selected = ' selected';
			?>
				<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
			<?php } ?>
		</select>
	<?php }else{
		echo "-";
	} ?>
</td>
<td class="white_space_unset columna_bsc">
	<?php if($model->seleccionadaObjetivos()){ ?>
		<select class="form-control single-select" name="id_perspectiva[]" style="width: 125px;">';
			<option value="0">Selecciona...</option>
			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
				$selected = '';
				if($opcion_perspectiva->id == $model->obtenerIdPerspectiva())
					$selected = ' selected';
			?>
				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
			<?php } ?>
		</select>
	<?php }else{
		echo "-";
	} ?>
</td>

