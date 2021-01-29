<style>
    ul {
        list-style-type: none;
    }

    a {
        color: #FCAC45;
        text-decoration: none;
    }

    .pricing-table-title {
        text-transform: uppercase;
        font-weight: 700;
        font-size: 2.6em;
        color: #FFF;
        margin-top: 15px;
        text-align: left;
        margin-bottom: 25px;
        text-shadow: 0 1px 1px rgba(0,0,0,0.4);
    }

    .pricing-table-title a {
        font-size: 0.6em;
    }

.clearfix:after {
    content: '';
    display: block;
    height: 0;
    width: 0;
    clear: both;
}
    .main-container{
        margin-top: 10vh;
        height: 55vh;
        background-color:white;
        margin-bottom: 200px;
        margin-left: 50px;
        margin-right: 50px;
    }
    .card {
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        transition: 0.3s;
        border-style: solid;
        border-width: 1px;
        margin: 5px;
    }

    .container {
        padding: 2px 16px;
    }
    .pricing-table {
        margin:  10px;
        text-align: center;
        -webkit-box-shadow: 0 0 15px rgba(0,0,0,0.4);
        box-shadow: 0 0 15px rgba(0,0,0,0.4);
        -webkit-transition: all 0.25s ease;
        -o-transition: all 0.25s ease;
        transition: all 0.25s ease;

    }
    .pricing-title {
        color: white;
        background: #FCAC45;
        padding: 20px 0;
        font-size: medium;
        text-transform: uppercase;
    }
    .pricing-table:hover {
        -webkit-transform: scale(1.06);
        -ms-transform: scale(1.06);
        -o-transform: scale(1.06);
        transform: scale(1.06);
    }
    .pricing-table.recommended .pricing-title {
        background: #FCAC45;
    }

    .pricing-table.recommended .pricing-action {
        background: #FCAC45;
    }

    .pricing-table .price {
        background: white;
        font-size: medium;
        font-weight: bold;
        padding: 20px 0;
        text-shadow: 0 1px 1px rgba(0,0,0,0.4);
    }
    
.table-list {
    background: #FFF;
    color: #403d3a;
    text-align:center;
}

.table-list li {
    font-size: 1.0em;
    font-weight: 700;
    padding: 12px 8px;
}

.table-list li:before {
    content: "\f00c";
    font-family: 'FontAwesome';
    color: #3fab91;
    display: inline-block;
    position: relative;
    right: 5px;
    font-size: 20px;
}

.table-list li span {
    font-weight: 400;
}

.table-list li span.unlimited {
    color: #FFF;
    background: #FCAC45;
    font-size: 0.9em;
    padding: 5px 7px;
    display: inline-block;
    -webkit-border-radius: 38px;
    -moz-border-radius: 38px;
    border-radius: 38px;
}


.table-list li:nth-child(2n) {
    background: #F0F0F0;
}

.table-buy {
    background: #FFF;
    padding: 15px;
    text-align: left;
    overflow: hidden;
}

.table-buy p {
    float: left;
    color: #37353a;
    font-weight: 700;
    font-size: 2.0em;
}

.table-buy p sup {
    font-size: 0.5em;
    position: relative;
    left: 5px;
}

.table-buy .pricing-action {
    float: right;
    color: #FFF;
    background: #FCAC45;
    padding: 10px 16px;
    -webkit-border-radius: 2px;
    -moz-border-radius: 2px;
    border-radius: 2px;
    font-weight: bold;
    font-size: 1.0em;
    -webkit-transition: all 0.25s ease;
    -o-transition: all 0.25s ease;
    transition: all 0.25s ease;
}

.table-buy .pricing-action:hover {
    color: #000;
}

.main-container h2{
    font-weight:bold;
}

/** ================
 * Responsive
 ===================*/
 @media only screen and (min-width: 768px) and (max-width: 959px) {
    .pricing-wrapper {
        width: 768px;
    }

    .pricing-table {
        width: 236px;
    }

    .table-list li {
        font-size: 1.3em;
    }

 }

 @media only screen and (max-width: 767px) {
    .pricing-wrapper {
        width: 420px;
    }

    .pricing-table {
        display: block;
        float: none;
        margin: 0 0 20px 0;
        width: 100%;
    }
 }

@media only screen and (max-width: 479px) {
    .pricing-wrapper {
        width: 300px;
    }
}
</style>



<div class="container">
    <div class="main-container">
        <h2>Nuestros paquetes</h2>
        <br>
        <p>La disponibilidad del contenido en HD (720p), Full HD (1080p), Ultra HD (4K) y HDR depende de tu servicio de internet y del dispositivo en uso. No todo el contenido está disponible en HD, Full HD, Ultra HD o HDR. Consulta los Términos de uso para obtener más información.</p>
        <br>
        <div class="row ">
            <?php for($i = 0; $i <  count($paquetes); $i++) { ?>
                <?php $value = $paquetes[$i]; ?>
                <div class="col-md-4">
                    <div class="pricing-table">
                        <h3 class="pricing-title"><?php echo $value->nombre;?></h3>
                        <div class="price">$<?php echo $value->precio;?> MXN/mes</div>
                        <!-- Lista de Caracteristicas / Propiedades -->
                        <ul class="table-list col-md-12">
                            <li>1 a <?php echo $value->max_users;?> <span>Usuarios</span></li>
                            <li>Acceso <span class="unlimited">ilimitado</span></li>
                            <li>Consultor <span>incluido</span></li>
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



<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
<script>
  $( document ).ready(function() {
    var my_nav = $(".my_nav")
    var src_logo = $('#logo_headbar').data('oscuro')
    $('#logo_headbar').attr('src', src_logo);
    
    my_nav.addClass("nav_scrl");
    my_nav.attr('disable_scrl', true);
});
</script>