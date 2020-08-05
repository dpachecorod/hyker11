$(document).ready(function() {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Respuestas');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Respuestas</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/analisis/instrucciones">Análisis del entorno</a></li>
									<li class="breadcrumb-item active">Respuestas</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#sesion').val() == '1') {
			tags += `			<a href="/analisis/general" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-group"></i>
										</a>`;
		}
	  tags += `				<a href="/analisis/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#sesion').val() == '1') {
			tags += `			<a href="/analisis/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Selecciona y ve los resultados de tu equipo
										</a>`;
		}
	  tags += `				<a href="/analisis/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs


    $('.btnNext').click(function(){
        $('.nav-tabs > .nav-item  > .active').parent().next('li').find('a').trigger('click');
    });

    $('.btnPrevious').click(function(){
        $('.nav-tabs > .nav-item  > .active').parent().prev('li').find('a').trigger('click');
    });
});

function prepararNueva(id, seccion){
    if(id < 5){
        $('#id_seccion').val(id);
        $('#seccion').val(id);
        $('#titulo_nueva').html('Nueva respuesta ('+ seccion +')');

        $('#label_respuesta').html('¿Que esta pasando en el entorno '+ seccion +' que sea una amenaza u oportunidad para nuestro negocio?');

        $('#respuesta').html('');
        $('#id_area_canvas').val('0');
        $('#id_perspectiva').val('0');
        $('#probabilidad').val('0');
        $('#impacto').val('0');

        $('#modalNuevaRespuesta').modal('show');
    }else{
        $('#seccion').val(id);
        $('#titulo_nueva_todos').html('Nueva respuesta ('+ seccion +')');

        $('#label_respuesta_todos').html('¿Que esta pasando en el entorno que sea una amenaza u oportunidad para nuestro negocio?');

        $('#id_entorno_todos').val('0');
        $('#id_amenaza_oportunidad_todos').val('0');
        $('#respuesta_todos').html('');
        $('#id_area_canvas_todos').val('0');
        $('#id_perspectiva_todos').val('0');
        $('#probabilidad_todos').val('0');
        $('#impacto_todos').val('0');

        $('#modalNuevaRespuestaTodos').modal('show');
    }
}

function prepararEditar(id, seccion, regresar){
    $.ajax({
        url: 'obtener-respuesta',
        type: 'POST',
        data: {
            id: id,
        },
        beforeSend: function(){
            $('#titulo_editar').html('Editar respuesta ('+ seccion +')');
        },
        success: function (data) {
            $('#label_respuesta_editar').html('¿Que esta pasando en el entorno '+ seccion +' que sea una amenaza u oportunidad para nuestro negocio?');
            $('#id_respuesta').val(data.respuesta['id']);
            $('#id_seccion_editar').val(data.respuesta['id_seccion']);
            $('#seccion_editar').val(regresar);
            $('#id_amenaza_oportunidad_editar').val(data.respuesta['tipo']);
            $('#respuesta_editar').html(data.respuesta['respuesta']);
            $('#id_area_canvas_editar').val(data.respuesta['id_area_canvas']);
            $('#id_perspectiva_editar').val(data.respuesta['id_perspectiva']);
            $('#probabilidad_editar').val(data.respuesta['probabilidad']);
            $('#impacto_editar').val(data.respuesta['impacto']);
        },
        complete: function(data){
            $('#modalEditarRespuesta').modal('show');
        }
    });
}

function prepararEliminar(id, respuesta, seccion, regresar){
    $('#contenedor_respuesta').html(respuesta);
    $('#contenedor_seccion').html(seccion);
    var url = $('#btn_eliminar').attr('href').split("=");
    $('#btn_eliminar').attr('href', url[0]+'='+id+'&seccion='+regresar);
    $('#modalConfirmarEliminar').modal('show');
}
