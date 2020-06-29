<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td class="white_space_unset"><?= $model->nombre ?></td>
<td class="white_space_unset"><?= $model->ingresos ?></td>
<td class="white_space_unset"><?= $model->trabajadores ?></td>
<td class="white_space_unset"><?= $model->diagnostico ?></td>
<td class="white_space_unset"><?= $model->mi_min.' - '.$model->mi_max ?></td>
<td class="white_space_unset"><?= $model->pe_min.' - '.$model->pe_max ?></td>
<td class="white_space_unset"><?= $model->me_min.' - '.$model->me_max ?></td>
<td class="white_space_unset">
	<?php if(isset($session['permisos'][53])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][53])){ ?>
					<a href="javascript:void(0)" onclick="prepararEditarSector('<?= $model->id ?>', '<?= $model->nombre ?>');" data-accion="guardar-sector" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
