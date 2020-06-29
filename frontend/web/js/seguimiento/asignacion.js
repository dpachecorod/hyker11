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
                    <a href="javascript:void(0)" id="visibilidad-objetivos" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="zmdi zmdi-eye"></i>
                    </a>

                    <a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-calendar"></i>
                    </a>
                </div>
            </div>
        </div>`;
  } else {
    tags += `		<div class="btn-group float-sm-right group_h">
										<a href="javascript:void(0)" id="visibilidad-objetivos" class="btn btn-success waves-effect waves-light btn_h">
											<i class="zmdi zmdi-eye"></i>
										</a>

                    <a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-calendar mr-1"></i>Regresa a tu planeación
                    </a>
                </div>
            </div>
        </div>`;
  }

  $('#header1').before(tags);
  // Aquí termina el código para sustituir breadcrumbs



	var copiar = 0;
	var id_btn_permitido = '';
	var id_usuario = $('#id_usuario').val();

	if($('#visibilidad_objetivos').val() == '0'){
		$('#visibilidad-objetivos').removeClass('btn-success');
		$('#visibilidad-objetivos').addClass('btn-warning');
		$('#visibilidad-objetivos').find('i').removeClass('zmdi-eye');
		$('#visibilidad-objetivos').find('i').addClass('zmdi-eye-off');
	}else{
		$('#visibilidad-objetivos').removeClass('btn-warning');
		$('#visibilidad-objetivos').addClass('btn-success');
		$('#visibilidad-objetivos').find('i').removeClass('zmdi-eye-off');
		$('#visibilidad-objetivos').find('i').addClass('zmdi-eye');
	}

	// if($('.bandera_' + id_usuario).length > 0){
	// 	$('#guardar_calendario').show();
	// } else {
	// 	$('#guardar_calendario').hide();
	// }

	$('.btn_agregar_iniciativa').click(function(){
  		var fila = this;
  		var id_sep = $(fila).attr('id').split('_');
  		var id_objetivo = id_sep[3];
  		var total_iniciativas = 0;
		$('#contenedor_iniciativas_'+id_objetivo).find('.row').each(function(){
			total_iniciativas++;
		});
  		$.ajax({
	        url: 'agregar-iniciativa',
	        type: 'POST',
	        data: {
	            id_objetivo: id_objetivo,
	        },
	        beforeSend: function(){

	        },
	        success: function (data) {
	        	total_iniciativas++;
				var iniciativa_fila = ''
									+'<div class="row mt-3" id="contenedor_iniciativa_'+data.iniciativa['id']+'">'
										+'<input type="hidden" name="id_iniciativa['+data.iniciativa['id_respuesta_objetivo']+'][]" value="'+data.iniciativa['id']+'" class="id_iniciativa">'
										+'<div class="col-md-1 text-center">'
											+'<p class="campo_id_iniciativa"><button type="button" class="btn btn-sm btn-circle-small btn-circle btn-primary p-0 fuente_pregunta_duda btn_borrar_iniciativa" data-id="'+data.iniciativa['id']+'" data-num="'+total_iniciativas+'">'+total_iniciativas+'</button></p>'
										+'</div>'
										+'<div class="col-md-6">'
											+'<input type="text" class="form-control" value="" name="iniciativa['+data.iniciativa['id_respuesta_objetivo']+'][]" />'
										+'</div>'
										+'<div class="col-md-5">'
											+'<select class="form-control" name="id_responsable['+data.iniciativa['id_respuesta_objetivo']+'][]">';
												for (var i = 0; i < data.usuarios.length; i++) {
		  											iniciativa_fila += '<option value="'+data.usuarios[i]['id']+'">'+data.usuarios[i]['nombre']+' '+data.usuarios[i]['apellido']+'</option>';
		  										}
						iniciativa_fila += '</select>'
										+'</div>'
										+'<div class="offset-md-1 col-md-11 mt-2">'
											+'<div class="input-group">'
						                  		+'<input type="text" class="form-control datepicker_inicio" name="fecha_inicio['+data.iniciativa['id_respuesta_objetivo']+'][]" autocomplete="off" value="'+data.iniciativa['fecha_inicio']+'" />'
						                  		+'<div class="input-group-prepend bg-warning">'
						                   			+'<span class="input-group-text">hasta</span>'
						                  		+'</div>'
						                  		+'<input type="text" class="form-control datepicker_fin" name="fecha_fin['+data.iniciativa['id_respuesta_objetivo']+'][]" autocomplete="off" value="'+data.iniciativa['fecha_fin']+'" />'
						                 	+'</div>'
										+'</div>'
									+'</div>';

				$('#contenedor_iniciativas_'+id_objetivo).append(iniciativa_fila);
			},
	        complete: function(){
	            $('.datepicker_inicio').datepicker({
			   		format: 'yyyy-mm-dd',
			   		autoclose: true,
				    language: 'es'
			   	}).on('show', function(e){
				    var tr = $('body').find('.datepicker-days table tbody tr');
				    tr.mouseover(function(){
				        $(this).addClass('week');
				    });
				    tr.mouseout(function(){
				        $(this).removeClass('week');
				    });
				    calculate_week_range(e);
				}).on('hide', function(e){
				    calculate_week_range(e);
				});

			   	$('.datepicker_fin').datepicker({
			   		format: 'yyyy-mm-dd',
			   		autoclose: true,
				    language: 'es'
			   	}).on('show', function(e){
				    var tr = $('body').find('.datepicker-days table tbody tr');
				    tr.mouseover(function(){
				        $(this).addClass('week');
				    });
				    tr.mouseout(function(){
				        $(this).removeClass('week');
				    });
				    calculate_week_range(e);
				}).on('hide', function(e){
				    calculate_week_range(e);
				});

				$('.btn_borrar_iniciativa').hover(
					function() {
					    $(this).html('<i class="fa fa-trash"></i>');
					    $(this).removeClass('btn-primary');
					    $(this).addClass('btn-danger');
				  	},
				  	function() {
				    	$(this).html($(this).data('num'));
					    $(this).removeClass('btn-danger');
					    $(this).addClass('btn-primary');
				  	}
				);

				$('.btn_borrar_iniciativa').click(function(){
					var id_iniciativa = $(this).data('id');
					$.ajax({
				        url: 'borrar-iniciativa',
				        type: 'POST',
				        data: {
				            id_iniciativa: id_iniciativa,
				        },
				        success: function (data) {
				        	if(data.borrada == '1'){
				        		$('#contenedor_iniciativa_'+id_iniciativa).remove();
				        		Lobibox.notify('success', {
				                    pauseDelayOnHover: true,
				                    size: 'mini',
				                    rounded: true,
				                    delayIndicator: false,
				                    icon: 'fa fa-check-circle',
				                    continueDelayOnInactiveTab: false,
				                    position: 'top right',
				                    msg: 'Iniciativa borrada.'
				                });
				        	}else{
				        		Lobibox.notify('error', {
				                    pauseDelayOnHover: true,
				                    size: 'mini',
				                    rounded: true,
				                    delayIndicator: false,
				                    icon: 'fa fa-check-circle',
				                    continueDelayOnInactiveTab: false,
				                    position: 'top right',
				                    msg: 'No se pudo borrar la iniciativa.'
				                });
				        	}
						}
				    });
				});
	        }
	    });
	});

	$('.btn_configurar_semaforo').click(function(){
		if(copiar == 0 || id_btn_permitido == $(this).attr('id')){
			id_btn_permitido = $(this).attr('id');
			var id_sep = $(this).attr('id').split('_');
			var id_objetivo = id_sep[3];
			var ano = $(this).data('ano');
			var mes = $(this).data('mes');
			var tipo_indicador = $('#tipo_indicador_'+id_objetivo+' option:selected').text();
			var id_tipo_indicador = $('#tipo_indicador_'+id_objetivo).val();

	  		$.ajax({
		        url: 'obtener-reglas',
		        type: 'POST',
		        data: {
		            id_objetivo: id_objetivo,
		            ano: ano,
		            mes: mes,
		        },
		        beforeSend: function(){
		        	$('#titulo_modal').html('Configurar regla ('+tipo_indicador+')');
		        	if(id_tipo_indicador != '3'){
		        		$('#contenedor_tipo_3').addClass('d-none');
		        		$('#contenedor_tipo_1_2').removeClass('d-none');
			        	$('#inicio_g').val('');
						$('#fin_g').val('');
						$('#inicio_r').val('');
						$('#fin_r').val('');
						$('#inicio_e').val('');
						$('#fin_e').val('');
						$('#origen_valor').html('<option value="0">Manual</option><option value="1">Sumatoria</option><option value="2">Promedio</option>');
					}else{
						$('#contenedor_tipo_1_2').addClass('d-none');
						$('#contenedor_tipo_3').removeClass('d-none');
						$('#valor_rojo').val('');
						$('#valor_verde').val('');
						$('#origen_valor').html('<option value="0">Manual</option><option value="2">Promedio</option>');
					}
					$('#no_aplica').val('0');
					$('#mes_elegido').val('0');
					$('#ano_elegido').val('0');
					$('#id_objetivo_elegido').val('0');

					if(ano != '0' && mes != '0'){
						if(!$('#contenedor_origen').hasClass('d-none')){
							$('#contenedor_origen').addClass('d-none');
						}
					}else{
						$('#contenedor_origen').removeClass('d-none');
					}
		        },
		        success: function (data) {
		        	if(data.no_aplica == '0'){
			        	$('#btn_no_aplica').removeClass('btn-success');
						$('#btn_no_aplica').addClass('btn-danger');
						$('#btn_no_aplica').html('<i class="fa fa-ban"></i> No aplica');

						if(id_tipo_indicador == '3'){
							$('#valor_rojo').prop('disabled', false);
							$('#valor_verde').prop('disabled', false);
						}else{
							$('#inicio_g').prop('disabled', false);
							$('#fin_g').prop('disabled', false);
							$('#inicio_r').prop('disabled', false);
							$('#fin_r').prop('disabled', false);
							$('#inicio_e').prop('disabled', false);
							$('#fin_e').prop('disabled', false);
						}
					}else{
						$('#btn_no_aplica').removeClass('btn-danger');
						$('#btn_no_aplica').addClass('btn-success');
						$('#btn_no_aplica').html('<i class="fa fa-check"></i> Si aplica');

						if(id_tipo_indicador == '3'){
							$('#valor_rojo').prop('disabled', true);
							$('#valor_verde').prop('disabled', true);
						}else{
							$('#inicio_g').prop('disabled', true);
							$('#fin_g').prop('disabled', true);
							$('#inicio_r').prop('disabled', true);
							$('#fin_r').prop('disabled', true);
							$('#inicio_e').prop('disabled', true);
							$('#fin_e').prop('disabled', true);
						}
					}


		        	if(id_tipo_indicador != '3'){
				  		$('#inicio_g').val(data.inicio_g);
						$('#fin_g').val(data.fin_g);
						$('#inicio_r').val(data.inicio_r);
						$('#fin_r').val(data.fin_r);
						$('#inicio_e').val(data.inicio_e);
						$('#fin_e').val(data.fin_e);
					}else{
						if(data.inicio_g == '0' || data.inicio_e == '0'){
							$('#valor_rojo').val('2');
							$('#valor_verde').val('1');
						}else{
							$('#valor_rojo').val(data.inicio_g);
							$('#valor_verde').val(data.inicio_e);
						}
					}
					$('#no_aplica').val(data.no_aplica);
					$('#mes_elegido').val(mes);
					$('#ano_elegido').val(ano);
					$('#id_objetivo_elegido').val(id_objetivo);
					$('#origen_valor').val(data.origen);
				},
		        complete: function(){
		            $('#modalNuevaRespuesta').modal('show');
		        }
		    });
	  	}else{
	  		var id_sep = id_btn_permitido.split('_');
			var id_objetivo = id_sep[3];
	  		if($(this).hasClass('semaforo_'+id_objetivo)){
  				var mes = $(this).data('mes');
				var ano = $(this).data('ano');
				var id_tipo_indicador = $('#tipo_indicador_'+id_objetivo).val();
				var no_aplica = $('#no_aplica').val();

				if(id_tipo_indicador != '3'){
					var inicio_g = $('#inicio_g').val();
					var fin_g = $('#fin_g').val();
					var inicio_r = $('#inicio_r').val();
					var fin_r = $('#fin_r').val();
					var inicio_e = $('#inicio_e').val();
					var fin_e = $('#fin_e').val();
					var origen = $('#origen_valor').val();
				}else{
					var inicio_g = $('#valor_rojo').val();
					var fin_g = '0';
					var inicio_r = '0';
					var fin_r = '0';
					var inicio_e = $('#valor_verde').val();
					var fin_e = '0';
					var origen = $('#origen_valor').val();
				}

	  			$.ajax({
			        url: 'guardar-reglas',
			        type: 'POST',
			        data: {
			            id_objetivo: id_objetivo,
			            ano: ano,
			            mes: mes,
			            inicio_g: inicio_g,
						fin_g: fin_g,
						inicio_r: inicio_r,
						fin_r: fin_r,
						inicio_e: inicio_e,
						fin_e: fin_e,
						no_aplica: no_aplica,
						origen: origen,
			        },
			        success: function (data) {
				  		if(data.guardado == '1'){
				  			Lobibox.notify('success', {
			                    pauseDelayOnHover: true,
			                    size: 'mini',
			                    rounded: true,
			                    delayIndicator: false,
			                    icon: 'fa fa-check-circle',
			                    continueDelayOnInactiveTab: false,
			                    position: 'top right',
			                    msg: 'Regla copiada.'
			                });
				  		}else{
							Lobibox.notify('error', {
			                    pauseDelayOnHover: true,
			                    size: 'mini',
			                    rounded: true,
			                    delayIndicator: false,
			                    icon: 'fa fa-check-circle',
			                    continueDelayOnInactiveTab: false,
			                    position: 'top right',
			                    msg: 'Error al copiar.'
			                });
				  		}
					}
			    });
	  		}
	  	}
	});

	$('#btn_guardar_reglas').click(function(){
		var no_aplica = $('#no_aplica').val();
		var mes = $('#mes_elegido').val();
		var ano = $('#ano_elegido').val();
		var id_objetivo = $('#id_objetivo_elegido').val();
		var id_tipo_indicador = $('#tipo_indicador_'+id_objetivo).val();
		if(id_tipo_indicador != '3'){
			var inicio_g = $('#inicio_g').val();
			var fin_g = $('#fin_g').val();
			var inicio_r = $('#inicio_r').val();
			var fin_r = $('#fin_r').val();
			var inicio_e = $('#inicio_e').val();
			var fin_e = $('#fin_e').val();
			var origen = $('#origen_valor').val();
		}else{
			var inicio_g = $('#valor_rojo').val();
			var fin_g = '0';
			var inicio_r = '0';
			var fin_r = '0';
			var inicio_e = $('#valor_verde').val();
			var fin_e = '0';
			var origen = $('#origen_valor').val();
		}

  		$.ajax({
	        url: 'guardar-reglas',
	        type: 'POST',
	        data: {
	            id_objetivo: id_objetivo,
	            ano: ano,
	            mes: mes,
	            inicio_g: inicio_g,
				fin_g: fin_g,
				inicio_r: inicio_r,
				fin_r: fin_r,
				inicio_e: inicio_e,
				fin_e: fin_e,
				no_aplica: no_aplica,
				origen: origen,
	        },
	        success: function (data) {
		  		if(data.guardado == '1'){
		  			Lobibox.notify('success', {
	                    pauseDelayOnHover: true,
	                    size: 'mini',
	                    rounded: true,
	                    delayIndicator: false,
	                    icon: 'fa fa-check-circle',
	                    continueDelayOnInactiveTab: false,
	                    position: 'top right',
	                    msg: 'Regla guardada.'
	                });
		  		}else{
					Lobibox.notify('error', {
	                    pauseDelayOnHover: true,
	                    size: 'mini',
	                    rounded: true,
	                    delayIndicator: false,
	                    icon: 'fa fa-check-circle',
	                    continueDelayOnInactiveTab: false,
	                    position: 'top right',
	                    msg: 'Error al guardar.'
	                });
		  		}
			},
	        complete: function(){
	            $('#modalNuevaRespuesta').modal('hide');
	        }
	    });
	});

	$('#btn_copiar_reglas').click(function(){
		var id_objetivo = $('#id_objetivo_elegido').val();
		var no_aplica = $('#no_aplica').val();
		var mes = $('#mes_elegido').val();
		var ano = $('#ano_elegido').val();

		if(copiar == 0){
			copiar = 1;

			var id_tipo_indicador = $('#tipo_indicador_'+id_objetivo).val();
			if(id_tipo_indicador != '3'){
				var inicio_g = $('#inicio_g').val();
				var fin_g = $('#fin_g').val();
				var inicio_r = $('#inicio_r').val();
				var fin_r = $('#fin_r').val();
				var inicio_e = $('#inicio_e').val();
				var fin_e = $('#fin_e').val();
			}else{
				var inicio_g = $('#valor_rojo').val();
				var fin_g = '0';
				var inicio_r = '0';
				var fin_r = '0';
				var inicio_e = $('#valor_verde').val();
				var fin_e = '0';
			}

			$('#modalNuevaRespuesta').modal('hide');
			$('.semaforo_'+id_objetivo).each(function() {
				if($(this).data('mes') != mes || $(this).data('ano') != ano){
		  			$(this).removeClass('btn-warning');
		  			$(this).addClass('btn-primary');
		  			$(this).find('i').removeClass('fa-cogs');
					$(this).find('i').addClass('fa-copy');
	  			}
			});

			$(this).removeClass('btn-primary');
  			$(this).addClass('btn-warning');
  			$(this).html('<i class="fa fa-copy"></i> Copiando');
		}else{
			copiar = 0;
			id_btn_permitido = '';

			$('#modalNuevaRespuesta').modal('hide');
			$('.semaforo_'+id_objetivo).each(function() {
				if($(this).data('mes') != mes || $(this).data('ano') != ano){
		  			$(this).removeClass('btn-primary');
		  			$(this).addClass('btn-warning');
					$(this).find('i').removeClass('fa-copy');
		  			$(this).find('i').addClass('fa-cogs');
	  			}
			});

			$(this).removeClass('btn-warning');
  			$(this).addClass('btn-primary');
  			$(this).html('<i class="fa fa-copy"></i> Copiar');
		}
	});

	$('#btn_no_aplica').click(function(){
		if($(this).hasClass('btn-success')){
			$(this).removeClass('btn-success');
			$(this).addClass('btn-danger');
			$(this).html('<i class="fa fa-ban"></i> No aplica');
			$('#no_aplica').val('0');

			if($('#contenedor_tipo_1_2').hasClass('d-none')){
				$('#valor_rojo').prop('disabled', false);
				$('#valor_verde').prop('disabled', false);
			}else{
				$('#inicio_g').prop('disabled', false);
				$('#fin_g').prop('disabled', false);
				$('#inicio_r').prop('disabled', false);
				$('#fin_r').prop('disabled', false);
				$('#inicio_e').prop('disabled', false);
				$('#fin_e').prop('disabled', false);
			}
		}else{
			$(this).removeClass('btn-danger');
			$(this).addClass('btn-success');
			$(this).html('<i class="fa fa-check"></i> Si aplica');
			$('#no_aplica').val('1');

			if($('#contenedor_tipo_1_2').hasClass('d-none')){
				$('#valor_rojo').prop('disabled', true);
				$('#valor_verde').prop('disabled', true);
			}else{
				$('#inicio_g').prop('disabled', true);
				$('#fin_g').prop('disabled', true);
				$('#inicio_r').prop('disabled', true);
				$('#fin_r').prop('disabled', true);
				$('#inicio_e').prop('disabled', true);
				$('#fin_e').prop('disabled', true);
			}
		}
	});

	$('.duracion_objetivo').bind('keyup change', function(e) {
		var max_meses = parseInt($('#maximo_meses').val());
		var contenido = $(this).val();
		if($.isNumeric(contenido)){
			contenido = parseInt(contenido);
			if(contenido < 0 || contenido > max_meses){
				$(this).val('0');
			}
		}else{
			$(this).val('0');
		}
	});


	$('.btn_borrar_iniciativa').hover(
		function() {
		    $(this).html('<i class="fa fa-trash"></i>');
		    $(this).removeClass('btn-primary');
		    $(this).addClass('btn-danger');
	  	},
	  	function() {
	    	$(this).html($(this).data('num'));
		    $(this).removeClass('btn-danger');
		    $(this).addClass('btn-primary');
	  	}
	);

	$('.btn_borrar_iniciativa').click(function(){
		var id_iniciativa = $(this).data('id');
		$.ajax({
	        url: 'borrar-iniciativa',
	        type: 'POST',
	        data: {
	            id_iniciativa: id_iniciativa,
	        },
	        success: function (data) {
	        	if(data.borrada == '1'){
	        		$('#contenedor_iniciativa_'+id_iniciativa).remove();
	        		Lobibox.notify('success', {
	                    pauseDelayOnHover: true,
	                    size: 'mini',
	                    rounded: true,
	                    delayIndicator: false,
	                    icon: 'fa fa-check-circle',
	                    continueDelayOnInactiveTab: false,
	                    position: 'top right',
	                    msg: 'Iniciativa borrada.'
	                });
	        	}else{
	        		Lobibox.notify('error', {
	                    pauseDelayOnHover: true,
	                    size: 'mini',
	                    rounded: true,
	                    delayIndicator: false,
	                    icon: 'fa fa-check-circle',
	                    continueDelayOnInactiveTab: false,
	                    position: 'top right',
	                    msg: 'No se pudo borrar la iniciativa.'
	                });
	        	}
			}
	    });
	});

	$('.datepicker_inicio').datepicker({
   		format: 'yyyy-mm-dd',
   		autoclose: true,
	    language: 'es'
   	}).on('show', function(e){
	    var tr = $('body').find('.datepicker-days table tbody tr');
	    tr.mouseover(function(){
	        $(this).addClass('week');
	    });
	    tr.mouseout(function(){
	        $(this).removeClass('week');
	    });
	    calculate_week_range(e);
	}).on('hide', function(e){
	    calculate_week_range(e);
	});

   	$('.datepicker_fin').datepicker({
   		format: 'yyyy-mm-dd',
   		autoclose: true,
	    language: 'es'
   	}).on('show', function(e){
	    var tr = $('body').find('.datepicker-days table tbody tr');
	    tr.mouseover(function(){
	        $(this).addClass('week');
	    });
	    tr.mouseout(function(){
	        $(this).removeClass('week');
	    });
	    calculate_week_range(e);
	}).on('hide', function(e){
	    calculate_week_range(e);
	});

   	var calculate_week_range = function(e){
	    var input = e.currentTarget;

	    // remove all active class
	    $('body').find('.datepicker-days table tbody tr').removeClass('week-active');

	    // add active class
	    var tr = $('body').find('.datepicker-days table tbody tr td.active.day').parent();
	    tr.addClass('week-active');

	    // find start and end date of the week

	    var date = e.date;
	    var start_date = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay() + 1);
	    var end_date = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay() + 7);

	    // make a friendly string
	    var friendly_string = start_date.getDate() + '/' + (start_date.getMonth() + 1) + '/' + start_date.getFullYear() + ' al ' + end_date.getDate() + '/' + (end_date.getMonth() + 1) + '/' + end_date.getFullYear();
	    $(input).val(friendly_string);
	}

	$('#visibilidad-objetivos').click(function(){
		if($(this).hasClass('btn-success')){
			$(this).removeClass('btn-success');
			$(this).addClass('btn-warning');
			$(this).find('i').removeClass('zmdi-eye');
			$(this).find('i').addClass('zmdi-eye-off');

			$('.id_objetivo_hidden').each(function() {
				var id_objetivo = $(this).val();
				$('#contenedor_total_iniciativas_'+id_objetivo).removeClass('d-none');
				$('#contenedor_comentarios_'+id_objetivo).removeClass('d-none');
				$('#contenedor_meta_'+id_objetivo).removeClass('col-md-6');
				$('#contenedor_meta_'+id_objetivo).addClass('col-md-12');
				$('#contenedor_duracion_'+id_objetivo).removeClass('col-md-6');
				$('#contenedor_duracion_'+id_objetivo).addClass('col-md-12');
			});

			$('#columna_meta').removeClass('columna_expandida');
			$('#columna_meta').addClass('columna_compresa');
			$('#columna_objetivo').removeClass('columna_objetivo_compresa');
			$('#columna_objetivo').addClass('columna_objetivo_expandida');
			$('#visibilidad_objetivos').val('0');
		}else{
			$(this).removeClass('btn-warning');
			$(this).addClass('btn-success');
			$(this).find('i').removeClass('zmdi-eye-off');
			$(this).find('i').addClass('zmdi-eye');

			$('.id_objetivo_hidden').each(function() {
				var id_objetivo = $(this).val();
				$('#contenedor_total_iniciativas_'+id_objetivo).addClass('d-none');
				$('#contenedor_comentarios_'+id_objetivo).addClass('d-none');
				$('#contenedor_meta_'+id_objetivo).removeClass('col-md-12');
				$('#contenedor_meta_'+id_objetivo).addClass('col-md-6');
				$('#contenedor_duracion_'+id_objetivo).removeClass('col-md-12');
				$('#contenedor_duracion_'+id_objetivo).addClass('col-md-6');
			});

			$('#columna_meta').removeClass('columna_compresa');
			$('#columna_meta').addClass('columna_expandida');
			$('#columna_objetivo').removeClass('columna_objetivo_expandida');
			$('#columna_objetivo').addClass('columna_objetivo_compresa');
			$('#visibilidad_objetivos').val('1');
		}
	});

	$('#valor_rojo').change(function(){
		if($(this).val() == '1'){
			$('#valor_verde').val('2');
		}else{
			$('#valor_verde').val('1');
		}
	});

	$('#valor_verde').change(function(){
		if($(this).val() == '1'){
			$('#valor_rojo').val('2');
		}else{
			$('#valor_rojo').val('1');
		}
	});
});


function instruccionesCal(id){
	$('#ModalLabel').text('');
	$('#ModalBody').text('');
	// $('#instruccionesM').modal('show');

	$.ajax({
		url: 'ins-cal',
		type: 'POST',
		data: id,
		success: function (data){
			switch(id) {
				case 1:
					$('#ModalLabel').text('OBJETIVO');
					$('#ModalBody').text(data.objetivo);
					$('#instruccionesM').modal('show');
					break;
				case 2:
					$('#ModalLabel').text('INDICADOR Y RESPONSABLE');
					$('#ModalBody').text(data.indicador);
					$('#instruccionesM').modal('show');
					break;
				case 3:
					$('#ModalLabel').text('META GLOBAL');
					$('#ModalBody').text(data.meta);
					$('#instruccionesM').modal('show');
					break;
				case 4:
					$('#ModalLabel').text('MESES');
					$('#ModalBody').text(data.mes);
					$('#instruccionesM').modal('show');
					break;
				case 5:
					$('#ModalLabel').text('TOTAL');
					$('#ModalBody').text(data.total);
					$('#instruccionesM').modal('show');
					break;
			}
		}
	});
}
