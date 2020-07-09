var a_href;

$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Panel');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Panel</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/foda/instrucciones">FODA</a></li>
									<li class="breadcrumb-item active">Panel</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if (($('#seccion_elegida').val() == '0') && ($('#id_tipo_cliente').val() == '1')) {
			tags += `			<a href="/foda/general" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-group"></i>
										</a>`;
		}
	  tags += `				<a href="/foda/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if (($('#seccion_elegida').val() == '0') && ($('#id_tipo_cliente').val() == '1')) {
			tags += `			<a href="/foda/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Selecciona y ve los resultados de tu equipo
										</a>`;
		}
	  tags += `				<a href="/foda/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



	var icono_actual = '';

	$('.area_btn').click(function(){
		var id_con = $(this).attr('id');
		var id_sep = id_con.split('_');
		var id_area = id_sep[1];

		$.ajax({
	        url: 'obtener-area',
	        type: 'POST',
	        data: {
	            id: id_area,
	        },
	        beforeSend: function(){
	            $('#btn_editar').attr('onclick', 'abrirExplicacionEditar("'+ id_area +'", "0");');
	        },
	        success: function (data) {
	        	$('.contenedor_area').attr('style', 'background-color: rgb('+ data.area['color'] +',0.5);');
						$('#contenedor_area_'+id_area).attr('style', 'background-color: rgb(21,90,216,0.5);');
	        	icono_actual = data.area['icono'];
	            $('#contenido_area_foda').attr('style', 'background-color: rgb(21,90,216,0.5);');
	            $('#encabezado_area_foda').html(data.area['nombre'] + ' <span class="float-right"><i id="icono_cerrar_foda" class="fa ' + data.area['icono'] + '"></i></span>');
	            $('#total_area_foda').html('Total de '+data.area['nombre'].toLowerCase());
	            $('#numero_area_foda').html(data.respuestas.length);
	            var contenido_tabla = '';
	            for (var i = 0; i < data.respuestas.length; i++) {
	            	contenido_tabla += '<tr>'
											+'<td class="white_space_unset" id="for_'+data.respuestas[i]['id']+'">' + data.respuestas[i]['contenido'] + '</td>'
										+'</tr>';
	            }
	            $('#tbody_tabla_resto_foda').html(contenido_tabla);
	        },
	        complete: function(data){
	            $('#area_foda').removeClass('col-lg-12');
				$('#area_foda').addClass('col-lg-8');
				$('#area_detalle').removeClass('d-none');

				$('#icono_cerrar_foda').hover(
					function() {
						$(this).removeClass();
						$(this).addClass('area_btn fa fa-close');
					}, function() {
						$(this).removeClass();
						$(this).addClass('area_btn fa ' + icono_actual);
					}
				);

				$('#icono_cerrar_foda').click(function(){
					$('#area_foda').removeClass('col-lg-8');
					$('#area_foda').addClass('col-lg-12');
					$('#area_detalle').addClass('d-none');
				});
	        }
	    });
    });

    $('#icono_cerrar_foda').hover(
		function() {
			$(this).removeClass();
			$(this).addClass('fa fa-close');
		}, function() {
			$(this).removeClass();
			$(this).addClass('fa ' + icono_actual);
		}
	);

	$('#icono_cerrar_foda').click(function(){
		$('#area_foda').removeClass('col-lg-8');
		$('#area_foda').addClass('col-lg-12');
		$('#area_detalle').addClass('d-none');
	});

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

    var seccion_elegida = $('#seccion_elegida').val();
    if(seccion_elegida != 0){
    	$('#area_'+seccion_elegida).trigger( "click" );
    	abrirEditar(seccion_elegida, 0);
    }
});

function abrirExplicacionEditar(id_area, origen){
	$.ajax({
        url: 'obtener-aviso',
        type: 'POST',
        data: {
            id: id_area,
        },
        beforeSend: function(){
            $('#tipo_ocultar_aviso').val('0');
            $('#modal'+ id_area +'Configuracion').modal('hide');
        },
        success: function (data) {
        	if(data.aviso == '0' || origen == '1'){
        		$('#btn_avanzar_aviso').attr('onclick', 'abrirEditar('+ id_area +', 0);');
        		$('#titulo_aviso').html(data.area['nombre']);
        		$('#contenido_aviso').html(data.area['explicacion_'+ data.tipo]);
        		$('#tipo_ocultar_aviso').val(data.tipo);
        		if(data.aviso == '0'){
	        		if($('#ocultar_explicacion').is(':checked')){
	                    $('#ocultar_explicacion').trigger('click');
	                }
	            }else{
	            	if(!$('#ocultar_explicacion').is(':checked')){
	                    $('#ocultar_explicacion').trigger('click');
	                }
	            }
                $('#valor_ocultar_aviso').val('0');
        		$('#modalAviso').modal('show');
	        }else{
				abrirEditar(id_area, 0);
	        }
        },
        complete: function(data){

        }
    });
}

function abrirEditar(id_area, omitir){
	var ocultar_aviso = $('#valor_ocultar_aviso').val();
	var tipo_aviso = $('#tipo_ocultar_aviso').val();

	$.ajax({
        url: 'obtener-detalle',
        type: 'POST',
        data: {
            id: id_area,
            ocultar_aviso: ocultar_aviso,
            tipo_aviso: tipo_aviso,
        },
        beforeSend: function(){
            $('#modalAviso').modal('hide');
        },
        success: function (data) {
        	if(data.respuestas.length > 0 || omitir == 1){
        		$('#titulo_configuracion_'+ id_area).html(data.area['nombre']);
        		$('#btn_descartadas_'+ id_area).html(data.area['nombre'] + ' previamente encontradas');
        		var contenido_tabla = '';
        		for (var i = 0; i < data.respuestas.length; i++) {
	            	contenido_tabla += '<tr id="fila_configuracion_'+id_area+'_'+data.respuestas[i]['id']+'">'
	            							+'<td class="col_50"><textarea class="form-control fuente_tabla" name="respuesta[]">'+data.respuestas[i]['contenido']+'</textarea></td>';
							contenido_tabla += '<td class="col_20"><select class="form-control single-select" name="id_area_canvas[]">';
								contenido_tabla += '<option value="0">Selecciona...</option>';
							for (var x = 0; x < data.opciones_canvas.length; x++) {
								var selected = '';
								if(data.opciones_canvas[x]['id'] == data.respuestas[i]['id_area_canvas']){
									selected = ' selected';
								}
								contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
							}
							contenido_tabla += '</select></td>';

							contenido_tabla += '<td class="col_20"><select class="form-control single-select" name="id_perspectiva[]">';
								contenido_tabla += '<option value="0">Selecciona...</option>';
							for (var x = 0; x < data.opciones_perspectivas.length; x++) {
								var selected = '';
								if(data.opciones_perspectivas[x]['id'] == data.respuestas[i]['id_perspectiva']){
									selected = ' selected';
								}
								contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
							}
							contenido_tabla += '</select></td>';
							contenido_tabla += '<td class="text-center col_10"><a href="javascript:void(0)" onclick="eliminarFila(\''+id_area+'\', \''+data.respuestas[i]['id']+'\');" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a><input type="hidden" name="id_respuesta[]" value="'+data.respuestas[i]['id']+'" /></td>';

					contenido_tabla += '</tr>';
	            }

	            $('#tbody_configuracion_' + id_area).html(contenido_tabla);
        		$('#modal'+ id_area +'Configuracion').modal('show');
        	}else{
        		$('#titulo_eleccion_'+ id_area).html(data.area['nombre'] + ' encontradas previamente');
        		$('#th_eleccion_' + id_area).html(data.area['nombre']);

    			var contenido_tabla = '';
    			if(data.preguntas.length > 0){
    				$('#btn_no_hubo_1').addClass('hide');
		    		for (var i = 0; i < data.preguntas.length; i++) {
		            	contenido_tabla += '<tr id="fila_eleccion_'+id_area+'_'+data.preguntas[i]['id']+'">'
		            							+'<td class="white_space_unset">'+data.preguntas[i]['contenido']+'</td>';
								contenido_tabla += '<td class="text-center"><div class="icheck-material-primary"><input type="checkbox" id="pregunta_elegida_'+id_area+'_'+data.preguntas[i]['id']+'" name="preguntas_elegidas[]" value="'+data.preguntas[i]['id']+'"/><label for="pregunta_elegida_'+id_area+'_'+data.preguntas[i]['id']+'"></label></div></td>';

						contenido_tabla += '</tr>';
		            }
		        }else{
		        	$('#btn_no_hubo_1').removeClass('hide');

		        	contenido_tabla += '<tr>'
		            							+'<td class="white_space_unset" colspan="2">No se encontraron respuestas previas.</td>';

						contenido_tabla += '</tr>';
		        }
	            $('#tbody_eleccion_' + id_area).html(contenido_tabla);
	            $('#id_area_eleccion_' + id_area).val(id_area);
        		$('#modal'+ id_area +'Eleccion').modal('show');
        	}
        },
        complete: function(data){

        }
    });
}

function abrirExplicacionDescartadas(id_area, origen){
	$.ajax({
        url: 'obtener-aviso-especifico',
        type: 'POST',
        data: {
            id: id_area,
            tipo: '1'
        },
        beforeSend: function(){
        	$('#tipo_ocultar_aviso').val('0');
          $('#modal'+ id_area +'Configuracion').modal('hide');
          if(origen == '1')
          	$('#modal'+ id_area +'Eleccion').modal('hide');
        },
        success: function (data) {
        	if(data.aviso == '0' || origen == '1'){
        		$('#btn_avanzar_aviso').attr('onclick', 'abrirDescartadas('+ id_area +');');
        		$('#titulo_aviso').html(data.area['nombre']);
        		$('#contenido_aviso').html(data.area['explicacion_1']);
        		$('#tipo_ocultar_aviso').val('1');
        		if(data.aviso == '0'){
	        		if($('#ocultar_explicacion').is(':checked')){
	                  	$('#ocultar_explicacion').trigger('click');
	              	}
            	}else{
            		if(!$('#ocultar_explicacion').is(':checked')){
                  		$('#ocultar_explicacion').trigger('click');
              		}
            	}

            	$('#valor_ocultar_aviso').val('0');
        		$('#modalAviso').modal('show');
	        }else{
				abrirDescartadas(id_area);
	        }
        },
        complete: function(data){

        }
    });
}

function abrirExplicacionDui(id_area){
	$.ajax({
        url: 'obtener-aviso-especifico',
        type: 'POST',
        data: {
            id: id_area,
            tipo: '2'
        },
        beforeSend: function(){
            $('#tipo_ocultar_aviso').val('0');
            $('#modal'+ id_area +'Eleccion').modal('hide');
        },
        success: function (data) {
        	if(data.aviso == '0'){
        		$('#btn_avanzar_aviso').attr('onclick', 'abrirEditar('+ id_area +', 1);');
        		$('#titulo_aviso').html(data.area['nombre']);
        		$('#contenido_aviso').html(data.area['explicacion_2']);
        		$('#tipo_ocultar_aviso').val('2');
        		if(data.aviso == '0'){
	        		if($('#ocultar_explicacion').is(':checked')){
	                    $('#ocultar_explicacion').trigger('click');
	                }
	            }else{
	            	if(!$('#ocultar_explicacion').is(':checked')){
	                    $('#ocultar_explicacion').trigger('click');
	                }
	            }
                $('#valor_ocultar_aviso').val('0');
        		$('#modalAviso').modal('show');
	        }else{
				abrirEditar(id_area, 1);
	        }
        },
        complete: function(data){

        }
    });
}

function abrirDescartadas(id_area){
	var ocultar_aviso = $('#valor_ocultar_aviso').val();
	var tipo_aviso = $('#tipo_ocultar_aviso').val();
	a_href = $.ajax({
        url: 'obtener-descartadas',
        type: 'POST',
        data: {
            id: id_area,
            ocultar_aviso: ocultar_aviso,
            tipo_aviso: tipo_aviso,
        },
        beforeSend: function(){
					$('#btn_avanzar_aviso').html('<i aria-hidden="true" class="fa fa-spinner fa-spin"></i> Cargando, espere por favor');
					$('#btn_avanzar_aviso').prop('onclick', null).off('click');
        },
        success: function (data) {
        	$('#th_eleccion_' + id_area).html(data.area['nombre']);
        	$('#titulo_eleccion_'+ id_area).html(data.area['nombre'] + ' encontradas previamente');
        	var contenido_tabla = '';
        	if(data.preguntas.length > 0){
	    		for (var i = 0; i < data.preguntas.length; i++) {
	    			var checked = '';
	    			if(data.preguntas[i]['elegida'] == '1')
	    				checked = ' checked';
	            	contenido_tabla += '<tr id="fila_eleccion_'+id_area+'_'+data.preguntas[i]['id']+'">'
	            							+'<td class="white_space_unset">'+data.preguntas[i]['contenido']+'</td>';
							contenido_tabla += '<td class="text-center"><div class="icheck-material-primary"><input type="checkbox" id="pregunta_elegida_'+id_area+'_'+data.preguntas[i]['id']+'" name="preguntas_elegidas[]" value="'+data.preguntas[i]['id']+'"'+checked+'/><label for="pregunta_elegida_'+id_area+'_'+data.preguntas[i]['id']+'"></label></div></td>';

					contenido_tabla += '</tr>';
	            }
            }else{
	        	$('#btn_no_hubo_1').removeClass('hide');

	        	contenido_tabla += '<tr>'
	            							+'<td class="white_space_unset" colspan="2">No se encontraron respuestas previas.</td>';

					contenido_tabla += '</tr>';
	        }
            $('#tbody_eleccion_' + id_area).html(contenido_tabla);
            $('#id_area_eleccion_' + id_area).val(id_area);
    		$('#modal'+ id_area +'Configuracion').modal('hide');
				$('#btn_avanzar_aviso').html('<i class="fa fa-check"></i> Entendido');
				$('#modalAviso').modal('hide');
    		$('#modal'+ id_area +'Eleccion').modal('show');
        },
        complete: function(data){

        }
    });
}

function cerrarModalAv(){
	$('#btn_avanzar_aviso').html('<i class="fa fa-check"></i> Entendido');
	a_href.abort();

	$.ajax({
        url: 'event',
        type: 'POST',
        data: {
            id: 1
        },
        success: function (data) {

        },
    });
}

function nuevaOpcion(id_area){
	$.ajax({
        url: 'obtener-nueva-respuesta',
        type: 'POST',
        data: {
            id: id_area,
        },
        beforeSend: function(){

        },
        success: function (data) {
        	var contenido_tabla = '';
    		contenido_tabla += '<tr id="fila_configuracion_'+id_area+'_'+data.id_respuesta+'">'
									+'<td class="col_50"><textarea class="form-control fuente_tabla" name="respuesta[]" required></textarea></td>';
					contenido_tabla += '<td class="col_20"><select class="form-control single-select" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
					for (var x = 0; x < data.opciones_canvas.length; x++) {
						contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'">'+data.opciones_canvas[x]['nombre']+'</option>';
					}
					contenido_tabla += '</select></td>';

					contenido_tabla += '<td class="col_20"><select class="form-control single-select" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
					for (var x = 0; x < data.opciones_perspectivas.length; x++) {
						contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'">'+data.opciones_perspectivas[x]['nombre']+'</option>';
					}
					contenido_tabla += '</select></td>';
					contenido_tabla += '<td class="text-center col_10"><a href="javascript:void(0)" onclick="eliminarFila(\''+id_area+'\', \''+data.id_respuesta+'\');" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a><input type="hidden" name="id_respuesta[]" value="'+data.id_respuesta+'" /></td>';

			contenido_tabla += '</tr>';
			$('#tbody_configuracion_' + id_area).append(contenido_tabla);
			$('#fila_configuracion_'+id_area+'_'+data.id_respuesta).find('textarea').focus();
			$('#tbody_configuracion_' + id_area).animate({ scrollTop: $('#tbody_configuracion_' + id_area).height() }, 1000);
        },
        complete: function(data){

        }
    });
}

function eliminarFila(id_area, id_respuesta){
	$.ajax({
        url: 'eliminar-respuesta',
        type: 'POST',
        data: {
            id_respuesta: id_respuesta,
        },
        beforeSend: function(){

        },
        success: function (data) {
        	$('#fila_configuracion_'+id_area+'_'+id_respuesta).remove();
        },
        complete: function(data){

        }
    });
}
