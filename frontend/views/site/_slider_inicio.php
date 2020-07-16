<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<?php if($model->tipo_slide == '0'){ ?>
	<div class="banner_item" data-bg-image="<?= file_exists($model->getPath()) ? $model->getUrl().'?t='.time() : Url::to('@web/images/slider_2/1.jpg') ?>">
<?php }else{ ?>
	<div class="banner_item video_item">
		<video width="100%" id="theVideo" muted="muted" class="theVideo">
			<source src="<?= file_exists($model->getPathVideo()) ? $model->getUrlVideo().'?t='.time() : 'http://clips.vorwaerts-gmbh.de/big_buck_bunny.mp4' ?>" />
		</video>
<?php } ?>
    <div class="container text-center">
        <div class="row">
            <div class="banner_text">
                <h4><?= $model->titulo ?></h4>
                <p><?= $model->descripcion ?></p>
                <a href="#contact_part" class="multi_button">Regístrate</a>
            </div>
        </div>
    </div>
</div>