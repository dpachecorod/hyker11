$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Objetivos estratégicos');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Objetivos estratégicos</h4>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/objetivos/reporte" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-bar-chart"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/objetivos/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs


	for(var i = 0; i < 9; i++){
		$('.o'+(i+1)).val(i+1).prop('selected', true);
	}


	var total_checados_fortalezas = 0;
	var colores_fortalezas = ['check_fortaleza_rojo', 'check_fortaleza_amarillo', 'check_fortaleza_verde', 'check_fortaleza_azul', 'check_fortaleza_rey', 'check_fortaleza_morado', 'check_fortaleza_fiusha', 'check_fortaleza_naranja'];
	var colores_restantes_fortalezas = [];
	var color_elegido_fortaleza = '';
	var total_ya_usados_fortaleza = 0;
	$('#contenedor_nuevas_fortalezas').find('.nueva_fortaleza').each(function(){
        total_ya_usados_fortaleza++;
    });
    for(var num_f = 0; num_f < total_ya_usados_fortaleza; num_f++){
    	color_fortaleza_actual = colores_fortalezas.shift();
		colores_restantes_fortalezas.push(color_fortaleza_actual);
    }

	$('.fortaleza_elegida').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_checados_fortalezas == 2){
        		total_checados_fortalezas = 0;
				color_elegido_fortaleza = colores_fortalezas.shift();
				colores_restantes_fortalezas.push(color_elegido_fortaleza);
			}
        	if(color_elegido_fortaleza == ''){
        		color_elegido_fortaleza = colores_fortalezas.shift();
				colores_restantes_fortalezas.push(color_elegido_fortaleza);
        	}
        	//Aqui va el poner el color
        	$(element).parent().addClass(color_elegido_fortaleza);

			total_checados_fortalezas++;
			if(total_checados_fortalezas == 2){
				var id_agregar = 'fila_fusion';
				$('#contenedor_unir_fortalezas').find('.'+color_elegido_fortaleza).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_agregar += '_'+id_afectado;
		        });
				var id_agregar_sep = id_agregar.split('_');

				$.ajax({
			        url: 'obtener-selectores-canvas',
			        type: 'POST',
			        data: {
			            id: $(element).val(),
			        },
			        beforeSend: function(){

			        },
			        success: function (data) {
						contenido_tabla = '<div class="row" id="'+id_agregar+'" class="nueva_fortaleza">';
						contenido_tabla += '<div class="form-group col-md-2">';
						contenido_tabla += '<label class="col-form-label form-control-label">Color</label>';
						contenido_tabla += '<div class="icheck-material-primary '+color_elegido_fortaleza+'">';
						contenido_tabla += '<input type="checkbox" id="dui_'+$(element).val()+'" value="0" class="dui_check" checked/>';
						contenido_tabla += '<input type="hidden" name="involucrados[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_tabla += '<label for="dui_'+$(element).val()+'"></label>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-4">';
						contenido_tabla += '<label class="col-form-label form-control-label">Nombre</label>';
						contenido_tabla += '<input class="form-control" type="text" name="nombre[]" value="">';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">Canvas</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_canvas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">BSC</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_perspectivas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';
						$('#contenedor_nuevas_fortalezas').append(contenido_tabla);
			        },
			        complete: function(data){
			            color_elegido_fortaleza = '';
			        }
			    });
			}
        }else{

        	var clases_tiene_sep = $(element).parent().attr('class').split(' ');
    		var color_usado_fortaleza = clases_tiene_sep[1];
    		var total_deschecar_fortaleza = 0;
    		$('#contenedor_unir_fortalezas').find('.'+color_usado_fortaleza).each(function(){
	            total_deschecar_fortaleza++;
	        });

        	if(total_deschecar_fortaleza == 2){
        		if(color_elegido_fortaleza != ''){
        			colores_fortalezas.push(color_elegido_fortaleza);
        			for( var i = 0; i < colores_restantes_fortalezas.length; i++){
					   	if ( colores_restantes_fortalezas[i] == color_elegido_fortaleza) {
				     		colores_restantes_fortalezas.splice(i, 1);
					   	}
					}

					//Se quita de ambos checks
	        		$('#contenedor_unir_fortalezas').find('.'+color_elegido_fortaleza).each(function(){
			            $(this).removeClass(color_elegido_fortaleza);
			            $(this).find('input').prop('checked', false);
			        });
        		}else{
        			colores_fortalezas.push(color_usado_fortaleza);
        			for( var i = 0; i < colores_restantes_fortalezas.length; i++){
					   	if ( colores_restantes_fortalezas[i] == color_usado_fortaleza) {
				     		colores_restantes_fortalezas.splice(i, 1);
					   	}
					}
        		}
        		var id_remover = 'fila_fusion';
				$('#contenedor_unir_fortalezas').find('.'+color_usado_fortaleza).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_remover += '_'+id_afectado;
		        });
		        $('#'+id_remover).remove();

        		//Se quita de ambos checks
        		$('#contenedor_unir_fortalezas').find('.'+color_usado_fortaleza).each(function(){
		            $(this).removeClass(color_usado_fortaleza);
		            $(this).find('input').prop('checked', false);
		        });
        		//Se usa ese color como el color elegido
        		color_elegido_fortaleza = '';
        		//Se deja total checados en 0
				total_checados_fortalezas = 0;
			}else{
				color_elegido_fortaleza = colores_restantes_fortalezas.pop();
				colores_fortalezas.push(color_elegido_fortaleza);
				color_elegido_fortaleza = '';
				total_checados_fortalezas--;
			}
        }
	});


	var total_checados_debilidades = 0;
	var colores_debilidades = ['check_debilidad_rojo', 'check_debilidad_amarillo', 'check_debilidad_verde', 'check_debilidad_azul', 'check_debilidad_rey', 'check_debilidad_morado', 'check_debilidad_fiusha', 'check_debilidad_naranja'];
	var colores_restantes_debilidades = [];
	var color_elegido_debilidad = '';
	var total_ya_usados_debilidad = 0;
	$('#contenedor_nuevas_debilidades').find('.nueva_debilidad').each(function(){
        total_ya_usados_debilidad++;
    });
    for(var num_f = 0; num_f < total_ya_usados_debilidad; num_f++){
    	color_debilidad_actual = colores_debilidades.shift();
		colores_restantes_debilidades.push(color_debilidad_actual);
    }

	$('.debilidad_elegida').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_checados_debilidades == 2){
        		total_checados_debilidades = 0;
				color_elegido_debilidad = colores_debilidades.shift();
				colores_restantes_debilidades.push(color_elegido_debilidad);
			}
        	if(color_elegido_debilidad == ''){
        		color_elegido_debilidad = colores_debilidades.shift();
				colores_restantes_debilidades.push(color_elegido_debilidad);
        	}
        	//Aqui va el poner el color
        	$(element).parent().addClass(color_elegido_debilidad);

			total_checados_debilidades++;
			if(total_checados_debilidades == 2){
				var id_agregar = 'fila_fusion';
				$('#contenedor_unir_debilidades').find('.'+color_elegido_debilidad).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_agregar += '_'+id_afectado;
		        });
				var id_agregar_sep = id_agregar.split('_');

				$.ajax({
			        url: 'obtener-selectores-canvas',
			        type: 'POST',
			        data: {
			            id: $(element).val(),
			        },
			        beforeSend: function(){

			        },
			        success: function (data) {
						contenido_tabla = '<div class="row" id="'+id_agregar+'" class="nueva_debilidad">';
						contenido_tabla += '<div class="form-group col-md-2">';
						contenido_tabla += '<label class="col-form-label form-control-label">Color</label>';
						contenido_tabla += '<div class="icheck-material-primary '+color_elegido_debilidad+'">';
						contenido_tabla += '<input type="checkbox" id="dui_'+$(element).val()+'" value="0" class="dui_check" checked/>';
						contenido_tabla += '<input type="hidden" name="involucrados[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_tabla += '<label for="dui_'+$(element).val()+'"></label>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-4">';
						contenido_tabla += '<label class="col-form-label form-control-label">Nombre</label>';
						contenido_tabla += '<input class="form-control" type="text" name="nombre[]" value="">';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">Canvas</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_canvas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">BSC</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_perspectivas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';
						$('#contenedor_nuevas_debilidades').append(contenido_tabla);
			        },
			        complete: function(data){
			            color_elegido_debilidad = '';
			        }
			    });
			}
        }else{

        	var clases_tiene_sep = $(element).parent().attr('class').split(' ');
    		var color_usado_debilidad = clases_tiene_sep[1];
    		var total_deschecar_debilidad = 0;
    		$('#contenedor_unir_debilidades').find('.'+color_usado_debilidad).each(function(){
	            total_deschecar_debilidad++;
	        });

        	if(total_deschecar_debilidad == 2){
        		if(color_elegido_debilidad != ''){
        			colores_debilidades.push(color_elegido_debilidad);
        			for( var i = 0; i < colores_restantes_debilidades.length; i++){
					   	if ( colores_restantes_debilidades[i] == color_elegido_debilidad) {
				     		colores_restantes_debilidades.splice(i, 1);
					   	}
					}

					//Se quita de ambos checks
	        		$('#contenedor_unir_debilidades').find('.'+color_elegido_debilidad).each(function(){
			            $(this).removeClass(color_elegido_debilidad);
			            $(this).find('input').prop('checked', false);
			        });
        		}else{
        			colores_debilidades.push(color_usado_debilidad);
        			for( var i = 0; i < colores_restantes_debilidades.length; i++){
					   	if ( colores_restantes_debilidades[i] == color_usado_debilidad) {
				     		colores_restantes_debilidades.splice(i, 1);
					   	}
					}
        		}
        		var id_remover = 'fila_fusion';
				$('#contenedor_unir_debilidades').find('.'+color_usado_debilidad).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_remover += '_'+id_afectado;
		        });
		        $('#'+id_remover).remove();

        		//Se quita de ambos checks
        		$('#contenedor_unir_debilidades').find('.'+color_usado_debilidad).each(function(){
		            $(this).removeClass(color_usado_debilidad);
		            $(this).find('input').prop('checked', false);
		        });
        		//Se usa ese color como el color elegido
        		color_elegido_debilidad = '';
        		//Se deja total checados en 0
				total_checados_debilidades = 0;
			}else{
				color_elegido_debilidad = colores_restantes_debilidades.pop();
				colores_debilidades.push(color_elegido_debilidad);
				color_elegido_debilidad = '';
				total_checados_debilidades--;
			}
        }
	});

	var total_checados_oportunidades = 0;
	var colores_oportunidades = ['check_oportunidad_rojo', 'check_oportunidad_amarillo', 'check_oportunidad_verde', 'check_oportunidad_azul', 'check_oportunidad_rey', 'check_oportunidad_morado', 'check_oportunidad_fiusha', 'check_oportunidad_naranja'];
	var colores_restantes_oportunidades = [];
	var color_elegido_oportunidad = '';
	var total_ya_usados_oportunidad = 0;
	$('#contenedor_nuevas_oportunidades').find('.nueva_oportunidad').each(function(){
        total_ya_usados_oportunidad++;
    });
    for(var num_f = 0; num_f < total_ya_usados_oportunidad; num_f++){
    	color_oportunidad_actual = colores_oportunidades.shift();
		colores_restantes_oportunidades.push(color_oportunidad_actual);
    }

	$('.oportunidad_elegida').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_checados_oportunidades == 2){
        		total_checados_oportunidades = 0;
				color_elegido_oportunidad = colores_oportunidades.shift();
				colores_restantes_oportunidades.push(color_elegido_oportunidad);
			}
        	if(color_elegido_oportunidad == ''){
        		color_elegido_oportunidad = colores_oportunidades.shift();
				colores_restantes_oportunidades.push(color_elegido_oportunidad);
        	}
        	//Aqui va el poner el color
        	$(element).parent().addClass(color_elegido_oportunidad);

			total_checados_oportunidades++;
			if(total_checados_oportunidades == 2){
				var id_agregar = 'fila_fusion';
				var id_accion_agregar = 'fila_accion';
				$('#contenedor_unir_oportunidades').find('.'+color_elegido_oportunidad).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_agregar += '_'+id_afectado;
		            id_accion_agregar += '_'+id_afectado;
		        });
				var id_agregar_sep = id_agregar.split('_');

				$.ajax({
			        url: 'obtener-selectores-canvas',
			        type: 'POST',
			        data: {
			            id: $(element).val(),
			        },
			        beforeSend: function(){
			        	//Aqui se debe de eliminar las filas de los individuales que compondran la union
			        	$('#fila_accion_'+id_agregar_sep[2]).remove();
			        	$('#fila_accion_'+id_agregar_sep[3]).remove();
			        },
			        success: function (data) {
						contenido_tabla = '<div class="row" id="'+id_agregar+'" class="nueva_oportunidad">';
						contenido_tabla += '<div class="form-group col-md-2">';
						contenido_tabla += '<label class="col-form-label form-control-label">Color</label>';
						contenido_tabla += '<div class="icheck-material-primary '+color_elegido_oportunidad+'">';
						contenido_tabla += '<input type="checkbox" id="dui_'+$(element).val()+'" value="0" class="dui_check" checked/>';
						contenido_tabla += '<input type="hidden" name="involucrados[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_tabla += '<label for="dui_'+$(element).val()+'"></label>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-4">';
						contenido_tabla += '<label class="col-form-label form-control-label">Nombre</label>';
						contenido_tabla += '<input class="form-control input_nombre" type="text" name="nombre[]" value="">';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">Canvas</label>';
						contenido_tabla += '<select class="form-control single-select select_canvas" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_canvas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">BSC</label>';
						contenido_tabla += '<select class="form-control single-select select_bsc" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_perspectivas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';
						$('#contenedor_nuevas_oportunidades').append(contenido_tabla);

						//Aqui se debe de crear la nueva fila de la union creada
						contenido_accion = '<div id="'+id_accion_agregar+'" class="row mt-4">';
						contenido_accion += '<div class="col-md-5">';
						contenido_accion += '<p class="fuente_accion_especifica contenido_nombre">Nueva</p>';
						contenido_accion += '<div class="row">';
						contenido_accion += '<div class="col-md-6">';
						contenido_accion += '<label class="titular_accion_especifica">Canvas</label>';
						contenido_accion += '<label class="contenido_accion_especifica contenido_canvas">-</label>';
						contenido_accion += '</div>';
						contenido_accion += '<div class="col-md-6">';
						contenido_accion += '<label class="titular_accion_especifica">BSC</label>';
						contenido_accion += '<label class="contenido_accion_especifica contenido_bsc">-</label>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						contenido_accion += '<div class="col-md-7">';
						contenido_accion += '<textarea class="form-control" name="accion[]" placeholder="Acción especifica"></textarea>';
						contenido_accion += '<input type="hidden" name="id_referencia[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						$('#contenedor_acciones_oportunidades').append(contenido_accion);
			        },
			        complete: function(data){
			            color_elegido_oportunidad = '';

			            $('.input_nombre').keyup(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_nombre = $(this).val();
							if(texto_nombre == '')
								texto_nombre = 'Nueva';
							$('#'+id_padre_accion).find('.contenido_nombre').html(texto_nombre);
						});

			            $('.select_canvas').change(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_canvas = $(this).find('option:selected').text();
							if($(this).val() == '0')
								texto_canvas = '-';
							$('#'+id_padre_accion).find('.contenido_canvas').html(texto_canvas);
						});

						$('.select_bsc').change(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_bsc = $(this).find('option:selected').text();
							if($(this).val() == '0')
								texto_bsc = '-';
							$('#'+id_padre_accion).find('.contenido_bsc').html(texto_bsc);
						});
			        }
			    });
			}
        }else{

        	var clases_tiene_sep = $(element).parent().attr('class').split(' ');
    		var color_usado_oportunidad = clases_tiene_sep[1];
    		var total_deschecar_oportunidad = 0;
    		$('#contenedor_unir_oportunidades').find('.'+color_usado_oportunidad).each(function(){
	            total_deschecar_oportunidad++;
	        });

        	if(total_deschecar_oportunidad == 2){
        		if(color_elegido_oportunidad != ''){
        			colores_oportunidades.push(color_elegido_oportunidad);
        			for( var i = 0; i < colores_restantes_oportunidades.length; i++){
					   	if ( colores_restantes_oportunidades[i] == color_elegido_oportunidad) {
				     		colores_restantes_oportunidades.splice(i, 1);
					   	}
					}

					//Se quita de ambos checks
	        		$('#contenedor_unir_oportunidades').find('.'+color_elegido_oportunidad).each(function(){
			            $(this).removeClass(color_elegido_oportunidad);
			            $(this).find('input').prop('checked', false);
			        });
        		}else{
        			colores_oportunidades.push(color_usado_oportunidad);
        			for( var i = 0; i < colores_restantes_oportunidades.length; i++){
					   	if ( colores_restantes_oportunidades[i] == color_usado_oportunidad) {
				     		colores_restantes_oportunidades.splice(i, 1);
					   	}
					}
        		}
        		var id_remover = 'fila_fusion';
        		var id_accion_remover = 'fila_accion';
				$('#contenedor_unir_oportunidades').find('.'+color_usado_oportunidad).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_remover += '_'+id_afectado;
		            id_accion_remover += '_'+id_afectado;
		            //Aqui se deben de crear las nuevas filas de los individuales que lo componen
		            $.ajax({
				        url: 'obtener-respuestas-foda',
				        type: 'POST',
				        data: {
				            id: id_afectado,
				        },
				        beforeSend: function(){
				        },
				        success: function (data) {
				        	contenido_accion = '<div id="fila_accion_'+id_afectado+'" class="row mt-4">';
							contenido_accion += '<div class="col-md-5">';
							contenido_accion += '<p class="fuente_accion_especifica contenido_nombre">'+data.nombre+'</p>';
							contenido_accion += '<div class="row">';
							contenido_accion += '<div class="col-md-6">';
							contenido_accion += '<label class="titular_accion_especifica">Canvas</label>';
							contenido_accion += '<label class="contenido_accion_especifica contenido_canvas">'+data.canvas+'</label>';
							contenido_accion += '</div>';
							contenido_accion += '<div class="col-md-6">';
							contenido_accion += '<label class="titular_accion_especifica">BSC</label>';
							contenido_accion += '<label class="contenido_accion_especifica contenido_bsc">'+data.bsc+'</label>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							contenido_accion += '<div class="col-md-7">';
							contenido_accion += '<textarea class="form-control" name="accion[]" placeholder="Acción especifica">'+data.accion+'</textarea>';
							contenido_accion += '<input type="hidden" name="id_referencia[]" value="'+id_afectado+'"/>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							$('#contenedor_acciones_oportunidades').append(contenido_accion);
			        	},
			        	complete: function(data){
		        		}
			    	});
		        });
		        $('#'+id_remover).remove();
		        $('#'+id_accion_remover).remove();

        		//Se quita de ambos checks
        		$('#contenedor_unir_oportunidades').find('.'+color_usado_oportunidad).each(function(){
		            $(this).removeClass(color_usado_oportunidad);
		            $(this).find('input').prop('checked', false);
		        });
        		//Se usa ese color como el color elegido
        		color_elegido_oportunidad = '';
        		//Se deja total checados en 0
				total_checados_oportunidades = 0;
			}else{
				color_elegido_oportunidad = colores_restantes_oportunidades.pop();
				colores_oportunidades.push(color_elegido_oportunidad);
				color_elegido_oportunidad = '';
				total_checados_oportunidades--;
			}
        }
	});

	var total_checados_amenazas = 0;
	var colores_amenazas = ['check_amenaza_rojo', 'check_amenaza_amarillo', 'check_amenaza_verde', 'check_amenaza_azul', 'check_amenaza_rey', 'check_amenaza_morado', 'check_amenaza_fiusha', 'check_amenaza_naranja'];
	var colores_restantes_amenazas = [];
	var color_elegido_amenaza = '';
	var total_ya_usados_amenaza = 0;
	$('#contenedor_nuevas_amenazas').find('.nueva_amenaza').each(function(){
        total_ya_usados_amenaza++;
    });
    for(var num_f = 0; num_f < total_ya_usados_amenaza; num_f++){
    	color_amenaza_actual = colores_amenazas.shift();
		colores_restantes_amenazas.push(color_amenaza_actual);
    }

	$('.amenaza_elegida').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_checados_amenazas == 2){
        		total_checados_amenazas = 0;
				color_elegido_amenaza = colores_amenazas.shift();
				colores_restantes_amenazas.push(color_elegido_amenaza);
			}
        	if(color_elegido_amenaza == ''){
        		color_elegido_amenaza = colores_amenazas.shift();
				colores_restantes_amenazas.push(color_elegido_amenaza);
        	}
        	//Aqui va el poner el color
        	$(element).parent().addClass(color_elegido_amenaza);

			total_checados_amenazas++;
			if(total_checados_amenazas == 2){
				var id_agregar = 'fila_fusion';
				var id_accion_agregar = 'fila_accion';
				$('#contenedor_unir_amenazas').find('.'+color_elegido_amenaza).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_agregar += '_'+id_afectado;
		            id_accion_agregar += '_'+id_afectado;
		        });
				var id_agregar_sep = id_agregar.split('_');

				$.ajax({
			        url: 'obtener-selectores-canvas',
			        type: 'POST',
			        data: {
			            id: $(element).val(),
			        },
			        beforeSend: function(){
			        	//Aqui se debe de eliminar las filas de los individuales que compondran la union
			        	$('#fila_accion_'+id_agregar_sep[2]).remove();
			        	$('#fila_accion_'+id_agregar_sep[3]).remove();
			        },
			        success: function (data) {
						contenido_tabla = '<div class="row" id="'+id_agregar+'" class="nueva_amenaza">';
						contenido_tabla += '<div class="form-group col-md-2">';
						contenido_tabla += '<label class="col-form-label form-control-label">Color</label>';
						contenido_tabla += '<div class="icheck-material-primary '+color_elegido_amenaza+'">';
						contenido_tabla += '<input type="checkbox" id="dui_'+$(element).val()+'" value="0" class="dui_check" checked/>';
						contenido_tabla += '<input type="hidden" name="involucrados[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_tabla += '<label for="dui_'+$(element).val()+'"></label>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-4">';
						contenido_tabla += '<label class="col-form-label form-control-label">Nombre</label>';
						contenido_tabla += '<input class="form-control input_nombre" type="text" name="nombre[]" value="">';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">Canvas</label>';
						contenido_tabla += '<select class="form-control single-select select_canvas" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_canvas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">BSC</label>';
						contenido_tabla += '<select class="form-control single-select select_bsc" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_perspectivas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';
						$('#contenedor_nuevas_amenazas').append(contenido_tabla);

						//Aqui se debe de crear la nueva fila de la union creada
						contenido_accion = '<div id="'+id_accion_agregar+'" class="row mt-4">';
						contenido_accion += '<div class="col-md-5">';
						contenido_accion += '<p class="fuente_accion_especifica contenido_nombre">Nueva</p>';
						contenido_accion += '<div class="row">';
						contenido_accion += '<div class="col-md-6">';
						contenido_accion += '<label class="titular_accion_especifica">Canvas</label>';
						contenido_accion += '<label class="contenido_accion_especifica contenido_canvas">-</label>';
						contenido_accion += '</div>';
						contenido_accion += '<div class="col-md-6">';
						contenido_accion += '<label class="titular_accion_especifica">BSC</label>';
						contenido_accion += '<label class="contenido_accion_especifica contenido_bsc">-</label>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						contenido_accion += '<div class="col-md-7">';
						contenido_accion += '<textarea class="form-control" name="accion[]" placeholder="Acción especifica"></textarea>';
						contenido_accion += '<input type="hidden" name="id_referencia[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_accion += '</div>';
						contenido_accion += '</div>';
						$('#contenedor_acciones_amenazas').append(contenido_accion);
			        },
			        complete: function(data){
			            color_elegido_amenaza = '';

			            $('.input_nombre').keyup(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_nombre = $(this).val();
							if(texto_nombre == '')
								texto_nombre = 'Nueva';
							$('#'+id_padre_accion).find('.contenido_nombre').html(texto_nombre);
						});

			            $('.select_canvas').change(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_canvas = $(this).find('option:selected').text();
							if($(this).val() == '0')
								texto_canvas = '-';
							$('#'+id_padre_accion).find('.contenido_canvas').html(texto_canvas);
						});

						$('.select_bsc').change(function() {
							var id_padre = $(this).parent().parent().attr('id');
							var id_padre_sep = id_padre.split('_');
							id_padre_sep[1] = 'accion';
							var id_padre_accion = id_padre_sep.join('_');
							var texto_bsc = $(this).find('option:selected').text();
							if($(this).val() == '0')
								texto_bsc = '-';
							$('#'+id_padre_accion).find('.contenido_bsc').html(texto_bsc);
						});
			        }
			    });
			}
        }else{

        	var clases_tiene_sep = $(element).parent().attr('class').split(' ');
    		var color_usado_amenaza = clases_tiene_sep[1];
    		var total_deschecar_amenaza = 0;
    		$('#contenedor_unir_amenazas').find('.'+color_usado_amenaza).each(function(){
	            total_deschecar_amenaza++;
	        });

        	if(total_deschecar_amenaza == 2){
        		if(color_elegido_amenaza != ''){
        			colores_amenazas.push(color_elegido_amenaza);
        			for( var i = 0; i < colores_restantes_amenazas.length; i++){
					   	if ( colores_restantes_amenazas[i] == color_elegido_amenaza) {
				     		colores_restantes_amenazas.splice(i, 1);
					   	}
					}

					//Se quita de ambos checks
	        		$('#contenedor_unir_amenazas').find('.'+color_elegido_amenaza).each(function(){
			            $(this).removeClass(color_elegido_amenaza);
			            $(this).find('input').prop('checked', false);
			        });
        		}else{
        			colores_amenazas.push(color_usado_amenaza);
        			for( var i = 0; i < colores_restantes_amenazas.length; i++){
					   	if ( colores_restantes_amenazas[i] == color_usado_amenaza) {
				     		colores_restantes_amenazas.splice(i, 1);
					   	}
					}
        		}
        		var id_remover = 'fila_fusion';
        		var id_accion_remover = 'fila_accion';
				$('#contenedor_unir_amenazas').find('.'+color_usado_amenaza).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_remover += '_'+id_afectado;
		            id_accion_remover += '_'+id_afectado;
		            //Aqui se deben de crear las nuevas filas de los individuales que lo componen
		            $.ajax({
				        url: 'obtener-respuestas-foda',
				        type: 'POST',
				        data: {
				            id: id_afectado,
				        },
				        beforeSend: function(){
				        },
				        success: function (data) {
				        	contenido_accion = '<div id="fila_accion_'+id_afectado+'" class="row mt-4">';
							contenido_accion += '<div class="col-md-5">';
							contenido_accion += '<p class="fuente_accion_especifica contenido_nombre">'+data.nombre+'</p>';
							contenido_accion += '<div class="row">';
							contenido_accion += '<div class="col-md-6">';
							contenido_accion += '<label class="titular_accion_especifica">Canvas</label>';
							contenido_accion += '<label class="contenido_accion_especifica contenido_canvas">'+data.canvas+'</label>';
							contenido_accion += '</div>';
							contenido_accion += '<div class="col-md-6">';
							contenido_accion += '<label class="titular_accion_especifica">BSC</label>';
							contenido_accion += '<label class="contenido_accion_especifica contenido_bsc">'+data.bsc+'</label>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							contenido_accion += '<div class="col-md-7">';
							contenido_accion += '<textarea class="form-control" name="accion[]" placeholder="Acción especifica">'+data.accion+'</textarea>';
							contenido_accion += '<input type="hidden" name="id_referencia[]" value="'+id_afectado+'"/>';
							contenido_accion += '</div>';
							contenido_accion += '</div>';
							$('#contenedor_acciones_amenazas').append(contenido_accion);
			        	},
			        	complete: function(data){
		        		}
			    	});
		        });
		        $('#'+id_remover).remove();
		        $('#'+id_accion_remover).remove();

        		//Se quita de ambos checks
        		$('#contenedor_unir_amenazas').find('.'+color_usado_amenaza).each(function(){
		            $(this).removeClass(color_usado_amenaza);
		            $(this).find('input').prop('checked', false);
		        });
        		//Se usa ese color como el color elegido
        		color_elegido_amenaza = '';
        		//Se deja total checados en 0
				total_checados_amenazas = 0;
			}else{
				color_elegido_amenaza = colores_restantes_amenazas.pop();
				colores_amenazas.push(color_elegido_amenaza);
				color_elegido_amenaza = '';
				total_checados_amenazas--;
			}
        }
	});

	$('.check_competencia').on('click', function() {
		if($(this).is(':checked')){

			var element = this;

			$.ajax({
		        url: 'obtener-selectores',
		        type: 'POST',
		        data: {
		            id: $(element).val(),
		        },
		        beforeSend: function(){

		        },
		        success: function (data) {
	        		var contenido_canvas = '';
	            	contenido_canvas += '<select class="form-control single-select" name="id_canvas[]" style="width: 125px;">';
						contenido_canvas += '<option value="0">Selecciona...</option>';
					for (var x = 0; x < data.opciones_canvas.length; x++) {
						var selected = '';
						if(data.opciones_canvas[x]['id'] == data.id_area_canvas){
							selected = ' selected';
						}
						contenido_canvas += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
					}
					contenido_canvas += '</select>';
					$(element).parent().parent().parent().find('.columna_canvas').html(contenido_canvas);


					var contenido_bsc = '';
	            	contenido_bsc += '<select class="form-control single-select" name="id_perspectiva[]" style="width: 125px;">';
						contenido_bsc += '<option value="0">Selecciona...</option>';
					for (var x = 0; x < data.opciones_perspectivas.length; x++) {
						var selected = '';
						if(data.opciones_perspectivas[x]['id'] == data.id_perspectiva){
							selected = ' selected';
						}
						contenido_bsc += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
					}
					contenido_bsc += '</select>';
					$(element).parent().parent().parent().find('.columna_bsc').html(contenido_bsc);
		        },
		        complete: function(data){

		        }
		    });
		}else{
			//Bloquear fila
			$(this).parent().parent().parent().find('.columna_canvas').html('-');
			$(this).parent().parent().parent().find('.columna_bsc').html('-');
		}
	});


	$('.check_canvas').on('click', function() {
		if($(this).is(':checked')){
			$('#selects_'+$(this).val()).collapse('show');
		}else{
			$('#selects_'+$(this).val()).collapse('hide');
		}
	});

	$('.input_nombre').keyup(function() {
		var id_padre = $(this).parent().parent().attr('id');
		var id_padre_sep = id_padre.split('_');
		id_padre_sep[1] = 'accion';
		var id_padre_accion = id_padre_sep.join('_');
		var texto_nombre = $(this).val();
		if(texto_nombre == '')
			texto_nombre = 'Nueva';
		$('#'+id_padre_accion).find('.contenido_nombre').html(texto_nombre);
	});

	$('.select_canvas').change(function() {
		var id_padre = $(this).parent().parent().attr('id');
		var id_padre_sep = id_padre.split('_');
		id_padre_sep[1] = 'accion';
		var id_padre_accion = id_padre_sep.join('_');
		var texto_canvas = $(this).find('option:selected').text();
		if($(this).val() == '0')
			texto_canvas = '-';
		$('#'+id_padre_accion).find('.contenido_canvas').html(texto_canvas);
	});

	$('.select_bsc').change(function() {
		var id_padre = $(this).parent().parent().attr('id');
		var id_padre_sep = id_padre.split('_');
		id_padre_sep[1] = 'accion';
		var id_padre_accion = id_padre_sep.join('_');
		var texto_bsc = $(this).find('option:selected').text();
		if($(this).val() == '0')
			texto_bsc = '-';
		$('#'+id_padre_accion).find('.contenido_bsc').html(texto_bsc);
	});

	/* Formular Objetivos*/

	var total_checados_objetivos = 0;
	var colores_objetivos = ['check_objetivo_rojo', 'check_objetivo_amarillo', 'check_objetivo_verde', 'check_objetivo_azul', 'check_objetivo_rey', 'check_objetivo_morado', 'check_objetivo_fiusha', 'check_objetivo_naranja'];
	var colores_restantes_objetivos = [];
	var color_elegido_objetivo = '';
	var total_ya_usados_objetivo = 0;
	$('#contenedor_nuevos_objetivos').find('.nuevo_objetivo').each(function(){
        total_ya_usados_objetivo++;
    });
    for(var num_f = 0; num_f < total_ya_usados_objetivo; num_f++){
    	color_objetivo_actual = colores_objetivos.shift();
		colores_restantes_objetivos.push(color_objetivo_actual);
    }

	$('.objetivo_elegido').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_checados_objetivos == 2){
        		total_checados_objetivos = 0;
				color_elegido_objetivo = colores_objetivos.shift();
				colores_restantes_objetivos.push(color_elegido_objetivo);
			}
        	if(color_elegido_objetivo == ''){
        		color_elegido_objetivo = colores_objetivos.shift();
				colores_restantes_objetivos.push(color_elegido_objetivo);
        	}
        	//Aqui va el poner el color
        	$(element).parent().addClass(color_elegido_objetivo);

			total_checados_objetivos++;
			if(total_checados_objetivos == 2){
				var id_agregar = 'fila_fusion';
				$('#contenedor_unir_objetivos').find('.'+color_elegido_objetivo).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_agregar += '_'+id_afectado;
		        });
				var id_agregar_sep = id_agregar.split('_');

				$.ajax({
			        url: 'obtener-selectores-canvas',
			        type: 'POST',
			        data: {
			            id: $(element).val(),
			        },
			        beforeSend: function(){

			        },
			        success: function (data) {
						contenido_tabla = '<div class="row" id="'+id_agregar+'" class="nuevo_objetivo">';
						contenido_tabla += '<div class="form-group col-md-2">';
						contenido_tabla += '<label class="col-form-label form-control-label">Color</label>';
						contenido_tabla += '<div class="icheck-material-primary '+color_elegido_objetivo+'">';
						contenido_tabla += '<input type="checkbox" id="duia_'+$(element).val()+'" value="0" class="dui_check" checked/>';
						contenido_tabla += '<input type="hidden" name="involucrados[]" value="'+id_agregar_sep[2]+'_'+id_agregar_sep[3]+'"/>';
						contenido_tabla += '<label for="duia_'+$(element).val()+'"></label>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-4">';
						contenido_tabla += '<label class="col-form-label form-control-label">Objetivo</label>';
						contenido_tabla += '<input class="form-control" type="text" name="objetivo[]" value="">';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">Canvas</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_area_canvas[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_canvas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_canvas[x]['id']+'"'+selected+'>'+data.opciones_canvas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';

						contenido_tabla += '<div class="form-group col-md-3">';
						contenido_tabla += '<label class="col-form-label form-control-label">BSC</label>';
						contenido_tabla += '<select class="form-control single-select" name="id_perspectiva[]">';
						contenido_tabla += '<option value="0">Selecciona...</option>';
						for (var x = 0; x < data.opciones_perspectivas.length; x++) {
							var selected = '';
							contenido_tabla += '<option value="'+data.opciones_perspectivas[x]['id']+'"'+selected+'>'+data.opciones_perspectivas[x]['nombre']+'</option>';
						}
						contenido_tabla += '</select>';
						contenido_tabla += '</div>';
						contenido_tabla += '</div>';
						$('#contenedor_nuevos_objetivos').append(contenido_tabla);
			        },
			        complete: function(data){
			            color_elegido_objetivo = '';
			        }
			    });
			}
        }else{

        	var clases_tiene_sep = $(element).parent().attr('class').split(' ');
    		var color_usado_objetivo = clases_tiene_sep[1];
    		var total_deschecar_objetivo = 0;
    		$('#contenedor_unir_objetivos').find('.'+color_usado_objetivo).each(function(){
	            total_deschecar_objetivo++;
	        });

        	if(total_deschecar_objetivo == 2){
        		if(color_elegido_objetivo != ''){
        			colores_objetivos.push(color_elegido_objetivo);
        			for( var i = 0; i < colores_restantes_objetivos.length; i++){
					   	if ( colores_restantes_objetivos[i] == color_elegido_objetivo) {
				     		colores_restantes_objetivos.splice(i, 1);
					   	}
					}

					//Se quita de ambos checks
	        		$('#contenedor_unir_objetivos').find('.'+color_elegido_objetivo).each(function(){
			            $(this).removeClass(color_elegido_objetivo);
			            $(this).find('input').prop('checked', false);
			        });
        		}else{
        			colores_objetivos.push(color_usado_objetivo);
        			for( var i = 0; i < colores_restantes_objetivos.length; i++){
					   	if ( colores_restantes_objetivos[i] == color_usado_objetivo) {
				     		colores_restantes_objetivos.splice(i, 1);
					   	}
					}
        		}
        		var id_remover = 'fila_fusion';
				$('#contenedor_unir_objetivos').find('.'+color_usado_objetivo).each(function(){
		            var id_afectado = $(this).find('input').val();
		            id_remover += '_'+id_afectado;
		        });
		        $('#'+id_remover).remove();

        		//Se quita de ambos checks
        		$('#contenedor_unir_objetivos').find('.'+color_usado_objetivo).each(function(){
		            $(this).removeClass(color_usado_objetivo);
		            $(this).find('input').prop('checked', false);
		        });
        		//Se usa ese color como el color elegido
        		color_elegido_objetivo = '';
        		//Se deja total checados en 0
				total_checados_objetivos = 0;
			}else{
				color_elegido_objetivo = colores_restantes_objetivos.pop();
				colores_objetivos.push(color_elegido_objetivo);
				color_elegido_objetivo = '';
				total_checados_objetivos--;
			}
        }
	});

	var total_objetivos_elegidos_existentes = 0;
	$('#seccion_existentes_seleccionar').find('.objetivo_elegible_existente').each(function(){
		if($(this).is(':checked'))
        	total_objetivos_elegidos_existentes++;
    });
	var total_objetivos_permitidos_existentes = $('#permitidos_objetivos_existentes').val();

	$('.objetivo_elegible_existente').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_objetivos_elegidos_existentes >=  total_objetivos_permitidos_existentes){
        		$(element).prop('checked', false);
        	}else{
        		total_objetivos_elegidos_existentes++;
        	}
        }else{
        	total_objetivos_elegidos_existentes--;
        }
	});


	var total_objetivos_elegidos_nuevos = 0;
	$('#seccion_nuevas_seleccionar').find('.objetivo_elegible_nuevo').each(function(){
    	if($(this).is(':checked'))
        	total_objetivos_elegidos_nuevos++;
    });
	var total_objetivos_permitidos_nuevos = $('#permitidos_objetivos_nuevos').val();

	$('.objetivo_elegible_nuevo').on('click', function() {
		var element = this;

        if($(element).is(':checked')){
        	if(total_objetivos_elegidos_nuevos >=  total_objetivos_permitidos_nuevos){
        		$(element).prop('checked', false);
        	}else{
        		total_objetivos_elegidos_nuevos++;
        	}
        }else{
        	total_objetivos_elegidos_nuevos--;
        }
	});

	$('.dui_check').on('click', function() {
		$(this).prop('checked', true);
	});

	/* Mapa estrategico */

	$('#contenedor_relaciones').find('input[type=hidden]').each(function(){
        var ids_relacion = $(this).val().split('-');
        var nombre_tipo_relacion = $(this).attr("name");
        var tipo_relacion_clase = 'first';
        if(nombre_tipo_relacion == 'relaciones[2][]'){
        	tipo_relacion_clase = 'seccond';
        }
        $('#drag-' + ids_relacion[0]).connections({
			'to': '#drag-'+ids_relacion[1],
			'class': tipo_relacion_clase,
		});
		$.repeat().add('connection').each($).connections('update').wait(0);
    });

	$('[id^="contenedor_bsc-"]').each(function(index) {
		var id_contenedor_sep = $(this).attr('id').split('-');
		$('.objetivo_perspectiva_'+id_contenedor_sep[1]).arrangeable();
	});

	$('[id^="drag-"]').each(function() {
		$(this).disableSelection();

	    $(this).draggable({
	        opacity: 0.7,
	        helper: 'clone',
	        scroll: true
	    });
	});

	var touchtime = 0;
	var delay = 400;
	var action = null;
	var bandera_accion = '0';

	$('#seccion-4').on('click', '.cartridge', function() {
		var elipse = this;
		var tipo_accion = $("input[name=tipo_accion]:checked").val();
	  	if((new Date().getTime() - touchtime) < delay){
	     	clearTimeout(action);
	     	touchtime=0;
	     	bandera_accion = $(elipse).attr('id');
	  	}else{
     		touchtime = new Date().getTime();
     		action = setTimeout(function(){
				if(bandera_accion != '0'){
					var id_origen = bandera_accion;
					var id_destino = $(elipse).attr('id');
					var clase_origen = '';
					var clase_destino = '';

					var lista_clases_origen = $('#'+id_origen).attr('class').split(/\s+/);
					$.each(lista_clases_origen, function(index, item) {
						if (item.match(/objetivo_perspectiva_.*/)) {
						  clase_origen = item;
						}
					});

					var lista_clases_destino = $('#'+id_destino).attr('class').split(/\s+/);
					$.each(lista_clases_destino, function(index, item) {
					    if (item.match(/objetivo_perspectiva_.*/)) {
						  clase_destino = item;
						}
					});

					if(clase_origen != clase_destino){
						if(tipo_accion == '1'){
							//Agregar input
							var total_inputs = 0;
							$('#contenedor_relaciones input').each(function(index) {
								if($(this).hasClass('ob_'+id_origen) && $(this).hasClass('ob_'+id_destino)){
									total_inputs++;
								}
							});

							if(total_inputs == 0){
								$('#' + id_origen).connections({
									'to': '#'+id_destino,
									'class': 'first',
								});
								$.repeat().add('connection').each($).connections('update').wait(0);

								var id_origen_sep = id_origen.split('-');
								var id_destino_sep = id_destino.split('-');
								var input_agregar = '<input type="hidden" class="ob_'+id_origen+' ob_'+id_destino+'" name="relaciones[1][]" value="'+id_origen_sep[1]+'-'+id_destino_sep[1]+'">';
						  		$('#contenedor_relaciones').append(input_agregar);
						  	}
						}

						if(tipo_accion == '2'){
							//Agregar input
							var total_inputs = 0;
							$('#contenedor_relaciones input').each(function(index) {
								if($(this).hasClass('ob_'+id_origen) && $(this).hasClass('ob_'+id_destino)){
									total_inputs++;
								}
							});

							if(total_inputs == 0){
								$('#' + id_origen).connections({
									'to': '#'+id_destino,
									'class': 'seccond',
								});
								$.repeat().add('connection').each($).connections('update').wait(0);

								var id_origen_sep = id_origen.split('-');
								var id_destino_sep = id_destino.split('-');
								var input_agregar = '<input type="hidden" class="ob_'+id_origen+' ob_'+id_destino+'" name="relaciones[2][]" value="'+id_origen_sep[1]+'-'+id_destino_sep[1]+'">';
						  		$('#contenedor_relaciones').append(input_agregar);
						  	}
						}

						if(tipo_accion == '3'){
							//Borrar input
							$('#contenedor_relaciones input').each(function(index) {
								if($(this).hasClass('ob_'+id_origen) && $(this).hasClass('ob_'+id_destino)){
									$('#' + id_origen).connections('borrar_'+id_destino);
									$(this).remove();
								}
							});
						}
					}else{
						//Alertar de dos en la misma seccion
						Lobibox.notify('error', {
		                    pauseDelayOnHover: true,
		                    size: 'mini',
		                    rounded: true,
		                    delayIndicator: false,
		                    icon: 'fa fa-exclamation-circle',
		                    continueDelayOnInactiveTab: false,
		                    position: 'top right',
		                    msg: 'No puedes relacionar objetivos de la misma área'
		                });
					}
				}
				bandera_accion = '0';
     		},delay);
	  	}
	});

	/*$('.supply').bezier({
		strokeColor :'#999',
  		strokeWidth : 5,
  		opacity : 1,
		fill :'none'
	});*/

	/* Mapa estrategico */

	$('#seccion_existentes_formular')
		.on('show.bs.collapse', function (e) {
			$('#campo_regresar_seccion_2').val('15');
		}).on('hide.bs.collapse', function (e) {
    		$('#campo_regresar_seccion_2').val('15');
		}
	);

	$('#seccion_nuevas_formular')
		.on('show.bs.collapse', function (e) {
			$('#campo_regresar_seccion_2').val('11');
		}).on('hide.bs.collapse', function (e) {
    		$('#campo_regresar_seccion_2').val('11');
		}
	);
});

function seleccionarFortalezas() {
	$('#agrupar_fortalezas').addClass('d-none');
	$('#seleccionar_fortalezas').removeClass('d-none');
}

function agruparFortalezas() {
	$('#seleccionar_fortalezas').addClass('d-none');
	$('#agrupar_fortalezas').removeClass('d-none');
}

function seleccionarDebilidades() {
	$('#agrupar_debilidades').addClass('d-none');
	$('#seleccionar_debilidades').removeClass('d-none');
}

function agruparDebilidades() {
	$('#seleccionar_debilidades').addClass('d-none');
	$('#agrupar_debilidades').removeClass('d-none');
}

function seleccionarOportunidades() {
	$('#agrupar_oportunidades').addClass('d-none');
	$('#seleccionar_oportunidades').removeClass('d-none');
}

function agruparOportunidades() {
	$('#seleccionar_oportunidades').addClass('d-none');
	$('#agrupar_oportunidades').removeClass('d-none');
}

function seleccionarAmenazas() {
	$('#agrupar_amenazas').addClass('d-none');
	$('#seleccionar_amenazas').removeClass('d-none');
}

function agruparAmenazas() {
	$('#seleccionar_amenazas').addClass('d-none');
	$('#agrupar_amenazas').removeClass('d-none');
}

function agregarNuevoObjetivo(id_perspectiva){
	$.ajax({
        url: 'agregar-objetivo',
        type: 'POST',
        data: {
            id_perspectiva: id_perspectiva,
        },
        beforeSend: function(){

        },
        success: function (data) {
    		var nueva_fila = '';

    		nueva_fila += '<tr id="fila_nuevo_objetivo_'+data.id+'">';
    		nueva_fila += '<td class="white_space_unset column_40">';
			nueva_fila += '<textarea class="form-control" name="objetivo_nuevo[]"></textarea>';
			nueva_fila += '</td>';
			nueva_fila += '<td class="white_space_unset column_30">';

        	nueva_fila += '<select class="form-control single-select" name="id_area_canvas_nuevo[]">';
			nueva_fila += '<option value="0">Selecciona...</option>';
			for (var x = 0; x < data.opciones_canvas.length; x++) {
				nueva_fila += '<option value="'+data.opciones_canvas[x]['id']+'">'+data.opciones_canvas[x]['nombre']+'</option>';
			}
			nueva_fila += '</select>';
			nueva_fila += '</td>';
			nueva_fila += '<td class="white_space_unset column_20">'+data.bsc+'</td>';
			nueva_fila += '<td class="white_space_unset column_10">';
			nueva_fila += '<input type="hidden" name="ids_nuevo[]" value="'+data.id+'">';
			nueva_fila += '<button type="button" class="btn btn-danger waves-effect waves-light" onclick="eliminarNuevoObjetivo('+data.id+');">';
			nueva_fila += '<i class="fa fa-trash"></i>';
			nueva_fila += '</button>';
			nueva_fila += '</td>';
			nueva_fila += '</tr>';

			$('#area_formular_nuevo_'+id_perspectiva).find('tbody').append(nueva_fila);
        },
        complete: function(data){

        }
    });
}

function eliminarNuevoObjetivo(id){
	$('#fila_nuevo_objetivo_'+id).remove();
}

function irFormular(){
	$('#badge_formular').addClass('seleccionada');
	$('#badge_seleccionar').removeClass('seleccionada');
	$('#badge_agrupar').removeClass('seleccionada');

	$('#seccionFormular').removeClass('d-none');
	$('#seccionSeleccionar').addClass('d-none');
	$('#seccionAgrupar').addClass('d-none');
}

function irSeleccionar(){
	$('#badge_seleccionar').addClass('seleccionada');
	$('#badge_formular').removeClass('seleccionada');
	$('#badge_agrupar').removeClass('seleccionada');

	$('#seccionSeleccionar').removeClass('d-none');
	$('#seccionFormular').addClass('d-none');
	$('#seccionAgrupar').addClass('d-none');
}

function irAgrupar(){
	$('#badge_agrupar').addClass('seleccionada');
	$('#badge_formular').removeClass('seleccionada');
	$('#badge_seleccionar').removeClass('seleccionada');

	$('#seccionAgrupar').removeClass('d-none');
	$('#seccionFormular').addClass('d-none');
	$('#seccionSeleccionar').addClass('d-none');
}

function guardarRegresar(regresar){
	$('#campo_regresar_seccion_2').val(regresar);
}
