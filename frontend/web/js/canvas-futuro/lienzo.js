$(document).ready(function() {
  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Preguntas');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Preguntas</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/canvas-futuro/instrucciones">Canvas Futuro</a></li>
									<li class="breadcrumb-item active">Preguntas</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#tipo_usuario').val() == '1') {
			tags += `			<a href="/canvas-futuro/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group"></i>
										</a>`;
		}
	  tags += `				<a href="/canvas-futuro/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#tipo_usuario').val() == '1') {
			tags += `			<a href="/canvas-futuro/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Selecciona y ve los resultados de tu equipo
										</a>`;
		}
	  tags += `				<a href="/canvas-futuro/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs




    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch').each(function() {
        new Switchery($(this)[0], $(this).data());
    });

    $('#ocultar_explicacion').change(function () {
        if($(this).is(':checked')){
            $('#valor_ocultar_aviso').val('1');
        }else{
            $('#valor_ocultar_aviso').val('0');
        }
    });

    $('#ocultar_explicacion_elegir').change(function () {
        if($(this).is(':checked')){
            $('#valor_ocultar_aviso_elegir').val('1');
        }else{
            $('#valor_ocultar_aviso_elegir').val('0');
        }
    });
});

function prepararAviso(id){
    $.ajax({
        url: 'obtener-aviso',
        type: 'POST',
        data: {
            id_area: id,
        },
        beforeSend: function(){
            $('#titulo_aviso').html('');
            $('#contenido_aviso').html('');
        },
        success: function (data) {
            if(data.aviso == '0'){
                $('#titulo_aviso').html(data.area['nombre']);
                $('#contenido_aviso').html(data.area['explicacion']);
                $('#btn_preparar_editar').attr('onclick', 'prepararEditar(\''+id+'\')');
                if($('#ocultar_explicacion').is(':checked')){
                    $('#ocultar_explicacion').trigger('click');
                }
                $('#valor_ocultar_aviso').val('0');
            }else{
                if(!$('#ocultar_explicacion').is(':checked')){
                    $('#ocultar_explicacion').trigger('click');
                }
                $('#valor_ocultar_aviso').val('1');
            }

            if(data.aviso == '0'){
                $('#modalAviso').modal('show');
            }else{
                prepararEditar(id);
            }
        },
        complete: function(data){
        }
    });
}

function mostrarAviso(id){
    $.ajax({
        url: 'obtener-aviso',
        type: 'POST',
        data: {
            id_area: id,
        },
        beforeSend: function(){
            $('#titulo_aviso').html('');
            $('#contenido_aviso').html('');
            $('#modalConfirmarEditar').modal('hide');
        },
        success: function (data) {

            if(data.aviso == '0'){
                if($('#ocultar_explicacion').is(':checked')){
                    $('#ocultar_explicacion').trigger('click');
                }
                $('#valor_ocultar_aviso').val('0');
            }else{
                if(!$('#ocultar_explicacion').is(':checked')){
                    $('#ocultar_explicacion').trigger('click');
                }
                $('#valor_ocultar_aviso').val('1');
            }

            $('#titulo_aviso').html(data.area['nombre']);
            $('#contenido_aviso').html(data.area['explicacion']);
            $('#btn_preparar_editar').attr('onclick', 'prepararEditar(\''+id+'\')');
        },
        complete: function(data){
            $('#modalAviso').modal('show');
        }
    });
}

function prepararEditar(id){
    var ocultar_aviso = $('#valor_ocultar_aviso').val();
	$.ajax({
        url: 'obtener-respuestas',
        type: 'POST',
        data: {
            id_area: id,
            ocultar_aviso: ocultar_aviso,
        },
        beforeSend: function(){
            $('#modalAviso').modal('hide');
            $('#titulo_editar').html('');
						$('#id_area_editar').val(id);
						$('#tbody_editar').html('');
        },
        success: function (data) {

            $('#titulo_editar').html(data.area['nombre']);
            $('#btn_mostrar_aviso').attr('onclick', 'mostrarAviso(\''+id+'\')');

        		var filas = '';

            if(data.bandera_tipo_u == 1){
							for (var i = 0; i < Object.keys(data.respuestas).length; i++) {
								var obj = data.respuestas[i];
	            	filas += '<tr id="fila_'+obj.id+'">';
	            	filas += '<td><input class="form-control fuente_tabla" type="text" name="respuesta[]" value="'+obj.respuesta+'" /></td>';
	            	filas += '<td class="text-center"><a href="javascript:void(0)" onclick="eliminarFila(\''+obj.id+'\');" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a><input type="hidden" name="id_respuesta[]" value="'+data.respuestas[i]['id']+'" /></td>';
	            	filas += '</tr>';
	            }
						} else {
							console.log('else');
							for (var i = 0; i < data.respuestas.length; i++) {
	            	filas += '<tr id="fila_'+data.respuestas[i]['id']+'">';
	            	filas += '<td><input class="form-control fuente_tabla" type="text" name="respuesta[]" value="'+data.respuestas[i]['respuesta']+'" /></td>';
	            	filas += '<td class="text-center"><a href="javascript:void(0)" onclick="eliminarFila(\''+data.respuestas[i]['id']+'\');" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a><input type="hidden" name="id_respuesta[]" value="'+data.respuestas[i]['id']+'" /></td>';
	            	filas += '</tr>';
	            }
						}
            $('#tbody_editar').html(filas);

            var filas = '';
            for (var i = 0; i < data.preguntas.length; i++) {
                filas += '<li>'+data.preguntas[i]['pregunta']+'</li>';
            }
            $('#listado_preguntas').html(filas);
        },
        complete: function(){
            $('#modalConfirmarEditar').modal('show');
        }
    });
}

function prepararAvisoElegir(id){
    $.ajax({
        url: 'obtener-aviso-elegir',
        type: 'POST',
        data: {
            id_area: id,
        },
        beforeSend: function(){
            $('#titulo_aviso_elegir').html('');
            $('#contenido_aviso_elegir').html('');
        },
        success: function (data) {
            if(data.aviso == '0'){
                $('#titulo_aviso_elegir').html(data.area['nombre']);
                $('#contenido_aviso_elegir').html(data.area['explicacion_eleccion']);
                $('#btn_preparar_elegir').attr('onclick', 'prepararElegir(\''+id+'\')');
                if($('#ocultar_explicacion_elegir').is(':checked')){
                    $('#ocultar_explicacion_elegir').trigger('click');
                }
                $('#valor_ocultar_aviso_elegir').val('0');
            }else{
                if(!$('#ocultar_explicacion_elegir').is(':checked')){
                    $('#ocultar_explicacion_elegir').trigger('click');
                }
                $('#valor_ocultar_aviso_elegir').val('1');
            }

            if(data.aviso == '0'){
                $('#modalAvisoElegir').modal('show');
            }else{
                prepararElegir(id);
            }
        },
        complete: function(data){
        }
    });
}

function mostrarAvisoElegir(id){
    $.ajax({
        url: 'obtener-aviso-elegir',
        type: 'POST',
        data: {
            id_area: id,
        },
        beforeSend: function(){
            $('#titulo_aviso_elegir').html('');
            $('#contenido_aviso_elegir').html('');
            $('#modalConfirmarElegir').modal('hide');
        },
        success: function (data) {

            if(data.aviso == '0'){
                if($('#ocultar_explicacion_elegir').is(':checked')){
                    $('#ocultar_explicacion_elegir').trigger('click');
                }
                $('#valor_ocultar_aviso_elegir').val('0');
            }else{
                if(!$('#ocultar_explicacion_elegir').is(':checked')){
                    $('#ocultar_explicacion_elegir').trigger('click');
                }
                $('#valor_ocultar_aviso_elegir').val('1');
            }

            $('#titulo_aviso_elegir').html(data.area['nombre']);
            $('#contenido_aviso_elegir').html(data.area['explicacion_eleccion']);
            $('#btn_preparar_elegir').attr('onclick', 'prepararElegir(\''+id+'\')');
        },
        complete: function(data){
            $('#modalAvisoElegir').modal('show');
        }
    });
}

function prepararElegir(id){
    var ocultar_aviso = $('#valor_ocultar_aviso_elegir').val();
    $.ajax({
        url: 'obtener-respuestas-elegir',
        type: 'POST',
        data: {
            id_area: id,
            ocultar_aviso: ocultar_aviso,
        },
        beforeSend: function(){
            $('#modalAvisoElegir').modal('hide');
            $('#titulo_elegir').html('');
            $('#id_area_elegir').val(id);
            $('#tbody_elegir').html('');
        },
        success: function (data) {
					// console.log(data.respuestas);

            $('#titulo_elegir').html(data.area['nombre']);
            $('#btn_mostrar_aviso_elegir').attr('onclick', 'mostrarAvisoElegir(\''+id+'\')');

            var filas = '';
            for (var i = 0; i < data.respuestas.length; i++) {
                filas += '<tr id="fila_'+data.respuestas[i]['id']+'">';
                filas += '<td>'+data.respuestas[i]['respuesta']+'</td>';
                filas += '<td class="text-center">';
                filas += '<div class="icheck-material-primary">';
                filas += '<input type="checkbox" id="respuesta_'+data.respuestas[i]['id']+'" name="respuesta[]" value="'+data.respuestas[i]['id']+'" '+data.respuestas[i]['elegida']+' />';
                filas += '<label for="respuesta_'+data.respuestas[i]['id']+'"></label>';
                filas += '</div>';
                filas += '</td>';
                filas += '</tr>';
            }
            $('#tbody_elegir').html(filas);
        },
        complete: function(){
            $('#modalConfirmarElegir').modal('show');
        }
    });
}

function eliminarFila(id){
	$('#fila_'+id).remove();
}

function agregarFila(){
	var id_ficticio = 0;

	$('#tbody_editar tr').each( function( index, element ){
		var id_conjunto = $( this ).attr('id');
		var id_sep = id_conjunto.split('_');
		if(parseInt(id_sep[1]) > id_ficticio){
			id_ficticio = parseInt(id_sep[1]);
		}
	});

	id_ficticio++;

	var fila = '';
	fila += '<tr id="fila_'+id_ficticio+'">';
	fila += '<td><input class="form-control" type="text" name="respuesta[]" value="" required /></td>';
	fila += '<td class="text-center"><a href="javascript:void(0)" onclick="eliminarFila(\''+id_ficticio+'\');" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a><input type="hidden" name="id_respuesta[]" value="'+id_ficticio+'" /></td>';
	fila += '</tr>';
    $('#tbody_editar').append(fila);
}
