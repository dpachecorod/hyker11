<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/motor/preguntas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetPreguntas = ListView::begin([
    'dataProvider' => $preguntasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_pregunta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Pregunta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Preguntas';

$this->params['breadcrumbs'][] = 'Motor económico';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetPreguntas->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset"><i class="fa fa-question-circle"></i> <span>Pregunta</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-list"></i> <span>Instrucciones</span></th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetPreguntas->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>
