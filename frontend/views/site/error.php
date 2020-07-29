<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
?>
<style>
body {
  background-color: lightblue;
}

h1 {
  color: white;
  text-align: center;
}

p {
  font-family: verdana;
  font-size: 20px;
}
</style>
<div class="site-error">
    <br><br><br><br><br>

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        Este error ha ocurrido mientras el servidor procesaba su solicitud.
    </p>
    <p>
        Favor de contactarnos si piensa que es un error del servidor.
    </p>

</div>
