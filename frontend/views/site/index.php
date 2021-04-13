<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\widgets\ListView;

use yii\bootstrap\ActiveForm;

use common\models\PaquetesCaracteristicas;

\TomLutzenberger\GoogleTagManager\GoogleTagManager::widget(); 
\TomLutzenberger\GoogleAnalytics\GoogleAnalytics::widget();


$widgetSlidesInicio = ListView::begin([
    'dataProvider' => $slidesInicioDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'itemView' => '_slider_inicio',
    'summary' => 'Imágen inicial {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetServicios = ListView::begin([
    'dataProvider' => $serviciosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'itemView' => '_servicio',
    'summary' => 'Servicio {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetAprende = ListView::begin([
    'dataProvider' => $temasDataProvider,
    'options' => [
        'tag' => 'div',
    ],
    'itemOptions' => [
        'tag' => false
    ],
    'itemView' => '_tema',
    'summary' => 'Tema {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->registerCssFile('@web/css/site/pricing.css');
$this->registerCssFile('@web/css/site/paquetes.css');

$this->title = 'Hiker 11';
?>

<!-- Load Facebook SDK for JavaScript -->
<div id="fb-root"></div>
    <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v8.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/es_LA/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>

<!-- Your Chat Plugin code -->
<div class="fb-customerchat"
    attribution=setup_tool
    page_id="262073271389635"
    theme_color="#ffc300"
    logged_in_greeting="¡Hola! ¿Cómo podemos ayudarte?"
    logged_out_greeting="¡Hola! ¿Cómo podemos ayudarte?">
</div>

<!--  Banner Part Start  -->
<section id="banner_part">
    <div class="slide_active">
        <?= $widgetSlidesInicio->renderItems(); ?>
    </div>
    <div class="banner_arrows">
        <i class="fa fa-angle-left banner_arrow_left"></i>
        <i class="fa fa-angle-right banner_arrow_right"></i>
    </div>
</section>
<!--  Banner Part End  -->

<!--  About Part Start  -->
<section id="about_part">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="about_encabezado section_head">
                    <h2 class="pagina"><?= $web_hiker_2->titulo ?></h2>
                    <?= $nosotros->descripcion ?>
                    <?= $nosotros->puntos ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!--  About Part End  -->

<!--  Service Part Start  -->
<section id="service_part">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="service_encabezado section_head">
                    <h2 class="pagina"><?= $web_hiker_3->titulo ?></h2>
                    <?= $web_hiker_3->descripcion ?>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="service_bottom text-center">
                <?= $widgetServicios->renderItems(); ?>
            </div>
        </div>
    </div>
</section>
<!--  Service Part End  -->

<!--  Sistemas Part Start  -->
<section id="sistemas_part">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sistemas_encabezado section_head">
                    <h2 class="pagina"><?= $web_hiker_4->titulo ?></h2>
                    <p><?= $sistemas->descripcion ?></p>
                    <div class="col-12">
                        <div class="row ">
                            <?php for($i = 0; $i <  count($paquetes); $i++) { ?>
                                <?php $value = $paquetes[$i]; ?>
                                <div class="col-md-6">
                                    <div class="pricing-table-p">
                                        <h3 class="pricing-title"><?php echo $value->nombre;?></h3>
                                        <div class="price">$<?php echo $value->precio;?> MXN/mes</div>
                                        <!-- Lista de Caracteristicas / Propiedades -->
                                        <ul class="table-list col-md-12">
                                            <li>1 a <?php echo $value->max_users;?> <span>Usuarios</span></li>
                                            <li>Acceso <span class="unlimited">ilimitado</span></li>
                                            <li>Consultor <span>incluido</span></li>
                                            <li><?php echo $value->trial_time;?> días <span>gratis</span></li>
                                        </ul>
                                        <!-- Contratar / Comprar -->
                                        <div class="table-buy">
                                            <p><?php echo $value->precio;?><sup>$/ mes</sup></p>
                                            <a href="/plataforma/login" class="pricing-action">Comprar</a>
                                        </div>
                                    </div>       
                                </div>
                            <?php } ?>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</section>
<!--  Sistemas Part End  -->

<!--  Blog Part Start  -->
<section id="blog_part">
    <div class="container">
        <div class="row">
            <div class="blog_encabezado section_head">
                <h2 class="pagina"><?= $web_hiker_5->titulo ?></h2>
                <?= $web_hiker_5->descripcion ?>
            </div>
        </div>
        <div class="row">
            <div class="blog_content_part">
                <!-- slick slider -->
                <?= $widgetAprende->renderItems(); ?>
            </div>
        </div>
    </div>
</section>
<!--  Blog Part End  -->

<!--  Contact Part Start  -->
<section id="contact_part">
    <div class="container">
        <?php $form = ActiveForm::begin(['action' => ['site/registrar'], 'enableClientScript' => false]); ?>
            <div class="row">
                <div class="col-sm-12">
                    <div class="contact_encabezado section_head">
                        <h2 class="pagina"><?= $web_hiker_6->titulo ?></h2>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="contact_form">
                        <div class="col-sm-6">
                            <input type="text" class="form-control c_name" name="nombre" placeholder="Nombre">
                        </div>
                        <div class="col-sm-6">
                            <input type="email" class="form-control c_email" name="correo" placeholder="Correo">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" class="form-control c_com" name="empresa" placeholder="Empresa">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" class="form-control c_typ" name="giro" placeholder="Giro de la empresa">
                        </div>
                        <div class="col-sm-12">
                            <input type="text" class="form-control c_num" name="movil" placeholder="Móvil"></textarea>
                        </div>
                        <div class="col-sm-12">
                            <textarea class="form-control c_num" name="mensaje" placeholder="Mensaje"></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="contact_info">
                        <ul>
                            <li class="c_call">
                                <i class="fa fa-phone"></i>
                                <aside>
                                    <h3>Linea Hiker11</h3>
                                    <a href="callto:<?= $registrate->telefono ?>"><?= $registrate->telefono_visible ?></a>
                                    <a> Av. Cuauhtémoc 818 interior D, Ciudad del Sol, Zapopan, Jalisco, C.P. 45050. </a>
                                    <a>contacto@hiker11.mx</a>
                                </aside>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-sm-12 text-center margin_top_20">
                    <div class="contact_form">
                        <form class="form-group">
                            <button type="submit" name="registrar" class="btn btn-primary">Registrar</button>
                            <!-- <a href="https://wa.me/524491875817" class="btn btn-primary">Registrar</a> -->
                        </form>
                    </div>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</section>
<!--  Contact Part End  -->
<!--  Links Redes Start  -->
<section id="links_redes">
    <link rel="stylesheet" href="backend\web\css\site\redes_sociales.css"/>
    <div class="redes">
        <ul class="sociales" style="padding-left: 0px">
            <li><a href="https://www.facebook.com/Hiker11-262073271389635/"><i class="fa fa-facebook-official fa-3x" aria-hidden="true"></i></a></li>
            <li><a href="https://www.linkedin.com/company/hiker11/"><i class="fa fa-linkedin-square fa-3x" aria-hidden="true"></i></a></li>
         </ul>
    </div>
</section>
<!--  Links Redes End  -->
