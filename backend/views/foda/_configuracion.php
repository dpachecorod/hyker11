<?php

use yii\helpers\Url;

$session = Yii::$app->session;

$nombre_tipo_empresa = '';
switch ($model->id_tipo_empresa) {
	case '1':
		$nombre_tipo_empresa = 'Micro';
		break;

	case '2':
		$nombre_tipo_empresa = 'Pequeña';
		break;

	case '3':
		$nombre_tipo_empresa = 'Mediana';
		break;
}

?>

<td class="white_space_unset"><?= $nombre_tipo_empresa ?></td>
<td class="white_space_unset"><?= $model->min_f ?></td>
<td class="white_space_unset"><?= $model->max_f ?></td>
<td class="white_space_unset"><?= $model->min_d ?></td>
<td class="white_space_unset"><?= $model->max_d ?></td>
<td class="white_space_unset">
	<?php if(isset($session['permisos'][51])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][51])){ ?>
					<a href="javascript:void(0)" onclick="prepararEditarConfiguracion('<?= $model->id ?>', '<?= $nombre_tipo_empresa ?>');" data-accion="guardar-configuracion" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
