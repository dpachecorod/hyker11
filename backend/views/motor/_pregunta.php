<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->pregunta ?></th>
<th><?= $model->tieneInstrucciones() ?></th>
<td>
	<?php if(isset($session['permisos'][94])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][94])){ ?>
					<a href="<?= Url::to(['motor/editar-pregunta', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
