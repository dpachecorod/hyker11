<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
?>
<style>

h1 {
  color: black;
  text-align: center;
  padding-top: 200px;
}
button{
  background-color: #FCAC45;
  border: none;
  color: white;
  padding: 20px 34px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 20px;
  cursor: pointer; 
  margin-left: 50%;
  transform: translateX(-50%);
}

p {
  font-family: verdana;
  font-size: 20px;
  text-align: center;
  padding-bottom: 40px;
  padding-top: 40px;
}
</style>
<div class="site-error">
    <br><br><br><br><br>

    <h1>¿Te has perdido?</h1>

    <p>
        No se ha podido encontrar la página. Podrás obtener <br> más información en nuestra página de inicio.
    </p>
    <form action="https://www.hiker11.com">
      <button type="submit">Regresar al inicio</button>
    </form>   
</div>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
<script>
  $( document ).ready(function() {
    var my_nav = $(".my_nav")
    var src_logo = $('#logo_headbar').data('oscuro');

			$('#logo_headbar').attr('src', src_logo);
			my_nav.addClass("nav_scrl");
});
</script>