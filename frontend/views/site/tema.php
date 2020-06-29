<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

$this->title = 'Hiker 11';
?>

<section style="padding-top: 130px; padding-bottom: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 text-center" style="margin-bottom: 50px;">
                <div class="section_head service_head">
                    <h2 class="pagina"><?= $tema->nombre ?></h2>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="service_bottom">
                <?= $tema->contenido ?>
            </div>
        </div>
    </div>
</section>