<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<div class="col-md-4 col-sm-6 col-xs-12">
    <div class="blog_content">
        <div class="blog_img_part">
            <!-- slick slide inner -->
            <div class="img_slide">
                <div class="blog_img">
                    <img src="<?= file_exists($model->getPath()) ? $model->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" alt="img">
                </div>
            </div>
            <div class="blog_img_inner">
                <div class="blog_date">
                    <h4><?= $model->obtenerDia() ?></h4>
                    <p><?= $model->obtenerMes() ?></p>
                </div>
                <a href="<?= Url::to(['site/tema', 'id' => $model->id]) ?>"><i class="fa fa-eye"></i></a>
            </div>
        </div>

        <div class="blog_des">
            <h3><?= $model->nombre ?></h3>
            <p><?= $model->obtenerPreviaResumida(80) ?></p>
            <a href="<?= Url::to(['site/tema', 'id' => $model->id]) ?>" class="blog_Read">Continuar leyendo<i class="fa fa-arrow-right"></i></a>
        </div>
    </div>
</div>