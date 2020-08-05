$(document).ready(function() {
	Date.prototype.getWeekNumber = function(){
		var d = new Date(Date.UTC(this.getFullYear(), this.getMonth(), this.getDate()));
		var dayNum = d.getUTCDay() || 7;
		d.setUTCDate(d.getUTCDate() + 4 - dayNum);
		var yearStart = new Date(Date.UTC(d.getUTCFullYear(),0,1));
		return Math.ceil((((d - yearStart) / 86400000) + 1)/7);
	};

	function checkWeek(s, sem) {
		var m = moment(s, 'YYYY-MM-DD').add((sem * 7), 'days');
		return m.toDate().getWeekNumber()+'-'+moment(s, 'YYYY-MM-DD').add((sem * 7), 'days').format('YYYY');
	}

	$('.btn_agregar_resultado').click(function(){
		var fila = this;
  		var id_sep = $(fila).attr('id').split('_');
  		var id_iniciativa = id_sep[3];
  		var total_resultados = 0;
		$('#contenedor_resultados_'+id_iniciativa).find('.row').each(function(){
			total_resultados++;
		});
		var total_semanas = $('#total_semanas_'+id_iniciativa).val();
		var fecha_inicio = $('#fecha_inicio_'+id_iniciativa).val();

  		$.ajax({
	        url: 'agregar-resultado',
	        type: 'POST',
	        data: {
	            id_iniciativa: id_iniciativa,
	        },
	        success: function (data) {
	        	total_resultados++;
	        	var deshabilitado = '';
				var resultado_fila = ''
								+'<div class="row" id="contenedor_resultado_'+data.resultado['id']+'">'
									+'<div class="col-md-12 form-group">'
										+'<label class="form-control-label label_boton">Resultado '+total_resultados+' <button id="btn_borrar_resultado_'+data.resultado['id']+'" type="button" class="btn btn-sm btn-circle-small btn-circle btn-danger p-0 btn_borrar_resultado"><i class="fa fa-trash"></i></button></label>'
										+'<textarea class="form-control" rows="2" name="nombre_resultado['+data.resultado['id']+']" id="nombre_resultado_'+data.resultado['id']+'"'+deshabilitado+'></textarea>'
									+'</div>'
									+'<div class="col-md-6 form-group">'
										+'<label class="form-control-label">Semana</label>'
										+'<select class="form-control" name="semana_resultado['+data.resultado['id']+']" id="semana_resultado_'+data.resultado['id']+'"'+deshabilitado+'>'
											+'<option value="0">Selecciona...</option>';
											for (var num_semana = 0; num_semana < total_semanas; num_semana++) {
	  											resultado_fila += '<option value="'+(num_semana + 1)+'">'+checkWeek(fecha_inicio, num_semana)+'</option>';
	  										}
				resultado_fila +=
										'</select>'
									+'</div>'
									+'<div class="col-md-6 form-group">'
										+'<label class="form-control-label">Responsable</label>'
										+'<select class="form-control" name="id_responsable_resultado['+data.resultado['id']+']" id="id_responsable_resultado_'+data.resultado['id']+'"'+deshabilitado+'>'
											+'<option value="0">Selecciona...</option>';
											for (var i = 0; i < data.usuarios.length; i++) {
	  											resultado_fila += '<option value="'+data.usuarios[i]['id']+'">'+data.usuarios[i]['nombre']+' '+data.usuarios[i]['apellido']+'</option>';
	  										}
				resultado_fila +=
										'</select>'
									+'</div>'
								+'</div>'

				$('#contenedor_resultados_'+id_iniciativa).append(resultado_fila);
				$('#contenedor_resultados_'+id_iniciativa).animate({ scrollTop: $('#contenedor_resultado_'+data.resultado['id']).height() * total_resultados }, 1000);
			},
			complete: function(){
				$('.btn_borrar_resultado').click(function(){
					var fila = this;
			  		var id_sep = $(fila).attr('id').split('_');
			  		var id_resultado = id_sep[3];

			  		var bandera_realizar = 0;

					var semana_ano_actual = $('#semana_actual').val();
					var semana_ano_actual_sep = semana_ano_actual.split('-');
					var semana_actual = semana_ano_actual_sep[0];
					var ano_actual = semana_ano_actual_sep[1];

					var semana_ano_elegida = $('#semana_resultado_'+id_resultado).val();
					if(semana_ano_elegida == '0'){
						bandera_realizar = 1;
					}else{
						var semana_ano_elegida_sep = $('#semana_resultado_'+id_resultado+' option:selected').text().split('-');
						var semana_elegida = semana_ano_elegida_sep[0];
						var ano_elegida = semana_ano_elegida_sep[1];

						if(ano_elegida >= ano_actual){
							if(ano_elegida > ano_actual){
								bandera_realizar = 1;
							}else{
								if(semana_elegida >= semana_actual){
									bandera_realizar = 1;
								}
							}
						}
					}

					if(bandera_realizar == 1){
						$.ajax({
					        url: 'borrar-resultado',
					        type: 'POST',
					        data: {
					            id_resultado: id_resultado,
					        },
					        success: function (data) {
					        	if(data.borrado == '1'){
					        		$('#contenedor_resultado_'+id_resultado).remove();
					        		$('#contenedor_resultado_chequeo_'+id_resultado).remove();
					        		Lobibox.notify('success', {
					                    pauseDelayOnHover: true,
					                    size: 'mini',
					                    rounded: true,
					                    delayIndicator: false,
					                    icon: 'fa fa-check-circle',
					                    continueDelayOnInactiveTab: false,
					                    position: 'top right',
					                    msg: 'Resultado borrado.'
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
					                    msg: 'No se pudo borrar el resultado.'
					                });
					        	}
							}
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
			                msg: 'No puedes eliminar un resultado extratemporal.'
			            });
					}
				});
			}
	    });
	});

	$('.btn_borrar_resultado').click(function(){
		var fila = this;
  		var id_sep = $(fila).attr('id').split('_');
  		var id_resultado = id_sep[3];

  		var bandera_realizar = 0;

		var semana_ano_actual = $('#semana_actual').val();
		var semana_ano_actual_sep = semana_ano_actual.split('-');
		var semana_actual = semana_ano_actual_sep[0];
		var ano_actual = semana_ano_actual_sep[1];

		var semana_ano_elegida = $('#semana_resultado_'+id_resultado).val();
		if(semana_ano_elegida == '0'){
			bandera_realizar = 1;
		}else{
			var semana_ano_elegida_sep = $('#semana_resultado_'+id_resultado+' option:selected').text().split('-');
			var semana_elegida = semana_ano_elegida_sep[0];
			var ano_elegida = semana_ano_elegida_sep[1];

			if(ano_elegida >= ano_actual){
				if(ano_elegida > ano_actual){
					bandera_realizar = 1;
				}else{
					if(semana_elegida >= semana_actual){
						bandera_realizar = 1;
					}
				}
			}
		}

		if(bandera_realizar == 1){
			$.ajax({
		        url: 'borrar-resultado',
		        type: 'POST',
		        data: {
		            id_resultado: id_resultado,
		        },
		        success: function (data) {
		        	if(data.borrado == '1'){
		        		$('#contenedor_resultado_'+id_resultado).remove();
		        		$('#contenedor_resultado_chequeo_'+id_resultado).remove();
		        		Lobibox.notify('success', {
		                    pauseDelayOnHover: true,
		                    size: 'mini',
		                    rounded: true,
		                    delayIndicator: false,
		                    icon: 'fa fa-check-circle',
		                    continueDelayOnInactiveTab: false,
		                    position: 'top right',
		                    msg: 'Resultado borrado.'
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
		                    msg: 'No se pudo borrar el resultado.'
		                });
		        	}
				}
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
                msg: 'No puedes eliminar un resultado extratemporal.'
            });
		}
	});

	var id_usuario = $('#id_usuario').val();

	// Al presionar el boton para agregar archivos, mandamos el click al input de archivos.
	$('#btn_abrir_input_archivos').click(function(){
		$('#msj').text('');
		$('#msj_observ').text('');
		$('#modal_file').click();
	});

	// Cada que se detecta que se subieron archivos (onChange), se van a tomar los nombres
	// de los archivos y se enviaran como "opciones" de un "Select".
	$("#modal_file").change(function() {
		var files = this.files;

		if(files.length > 0){
			for (var i = 0; i < files.length; i++){
				var file = files[i];
				var file_type = files[i].type;
				var reader = new FileReader();
				reader.onload = fileIsLoaded(i);
				reader.readAsDataURL(file);
			}
		}
	});

	// En esta función se obtiene el nombre y tamaño de cada archivo y los imprime en
	// el "Select".
	function fileIsLoaded(e){
		var formData = new FormData();
		var archivo_modal = document.getElementById('modal_file');

		var size = archivo_modal.files[e].size;
		if((size/1000) <= 70262){
			var filename = archivo_modal.files[e].name;

		  var option = document.createElement("option");
		  option.setAttribute("value", filename);
		  var t = document.createTextNode(filename + ', ' + (size / 1000) + ' KB');
		  option.appendChild(t);
			document.getElementById("mySelect").style.visibility = "visible";
		  document.getElementById("mySelect").appendChild(option);
			$('#mySelect').val(filename);
			document.getElementById("btn_borrar").style.visibility = "visible";
			document.getElementById("btn_ver").style.visibility = "visible";
		} else {
			document.getElementById("msj").style.visibility = "visible";
			document.getElementById("msj").style.color = "red";
			document.getElementById("msj").innerHTML = 'El archivo debe ser menor a 100MB';
		}
	}

});

var bandera_guardar_arch = 0;

// Función para guardar los archivos del modal, por cada archivo que se haya seleccionado
// se va a mandar a la siguiente función con ajax, así mismo sólo una vez se guardará la
// observación que se escribió en el textarea.
function guardar_archivos_modal(){
	if(bandera_guardar_arch == 0){
		$('#msj').text('');
		$('#msj_observ').text('');

		var files = document.getElementById("modal_file").files;

		if(files.length > 0){
			for (var i = 0; i < files.length; i++){
				var file = files[i];
				var file_type = files[i].type;
				var reader = new FileReader();

				$('#mySelect').children().each(function(){
					if($(this).val() == files[i].name){
						reader.onload = SaveLoadedFiles(i);
						reader.readAsDataURL(file);
					}
				});

			}
		}

		var observ = $("#observacion").val();
		var id_resultado = $("#id_resultado_modal").text();
		// console.log(observ + 'aaaa' + id_resultado);
		// return;
		$.ajax({
					url: 'guardar-observ',
					type: 'POST',
					data: {
							observacion : observ, id_resultado : id_resultado
					},
					success: function (data) {
						document.getElementById("msj_observ").style.visibility = "visible";
						$("#resultado_obs_" + id_resultado).val(observ);
						document.getElementById("msj_observ").style.color = "green";
						document.getElementById("msj_observ").innerHTML = data.respuestas.respuesta;
					}
			});
	}
}

// Se reciben los archivos y uno por uno se detecta el nombre, tipo de archivo, el
// id de resultados_iniciativas al que se enlazará.
function SaveLoadedFiles(e) {
	var formData = new FormData();
	var id_resultado = $("#id_resultado_modal").text();
	var name = 'file';
	var archivo_modal = document.getElementById('modal_file');
	var archivo = archivo_modal.files[e];
	var filename = archivo_modal.files[e].name;

	formData.append('id_usuario', id_usuario);
	formData.append('id_resultado', id_resultado);
	formData.append('filename', filename);
	formData.append(name, archivo, filename);

	if((archivo_modal.files[e].size / 1000) <= 70262){
		$.ajax({
			url: "guardar-archivo",
			data: formData,
			contentType: false,
			cache: false,
			processData:false,
			type: "POST",
			dataType: "json",
			beforeSend: function(){
				$('#guardar_archivos').html('<i aria-hidden="true" class="fa fa-spinner fa-spin"></i> Subiendo, espere por favor');
				// $('#guardar_archivos').prop('onclick', null);
				bandera_guardar_arch = 1;
			},
			success: function(respuesta){
				$('#guardar_archivos').html('Guardar');
				if(respuesta.respuestas.respuesta == true){
					// swal("¡Guardado exitóso!", "Archivo actualizado correctamente.", "success");
					document.getElementById("msj").style.visibility = "visible";
					document.getElementById("msj").style.color = "green";
					document.getElementById("msj").innerHTML = 'Archivos guardados correctamente';
				}else{
					// swal("¡Guardado erroneo!", "Ocurrio un error al intentar guardar el archivo.", "error");
					document.getElementById("msj").style.visibility = "visible";
					document.getElementById("msj").style.color = "red";
					document.getElementById("msj").innerHTML = 'Error al cargar archivos';
				}

				// $(element).attr('onclick','guardar_archivos_modal()');
				// $('#guardar_archivos').prop('onclick', guardar_archivos_modal());
				bandera_guardar_arch = 0;
			},
			error:function(jqXHR, textStatus, errorThrown){
				// var err = JSON.stringify( xhr.responseText );
				// swal("¡Guardado erroneo!", "Ocurrio un error al intentar guardar el archivo.", "error");
				document.getElementById("msj").style.visibility = "visible";
				document.getElementById("msj").style.color = "red";
				document.getElementById("msj").innerHTML = 'Error en la funcion '+jqXHR.status+' ' + errorThrown +' '+jqXHR.responseText;
			}
		});
	} else {
		document.getElementById("msj").style.visibility = "visible";
		document.getElementById("msj").style.color = "red";
		document.getElementById("msj").innerHTML = 'El archivo debe ser menor a 70MB';
	}
}

// Función que envía los datos al modal
function archivos_modal(responsable, nombre_resultado, id_resultado){
	$('#mySelect').empty();
	var observ = $("#resultado_obs_" + id_resultado).val();
	$('#observacion').val(observ);

	$.ajax({
		url: "get-all-f",
		data: {
			id_resultado: id_resultado
		},
		type: "POST",
		dataType: "json",
		success: function(respuesta){
			$('#eF_'+id_resultado).val(respuesta);
			var files = jQuery.parseJSON(document.getElementById("eF_" + id_resultado).value);
		  files = Object.values(files);

			if(files.length > 0){

				for(var i = 0; i < files.length; i++) {
					var option = document.createElement("option");
				  option.setAttribute("value", files[i]);
				  var t = document.createTextNode(files[i]);
				  option.appendChild(t);
					document.getElementById("mySelect").style.visibility = "visible";
				  document.getElementById("mySelect").appendChild(option);
					document.getElementById("btn_ver").style.visibility = "visible";
					document.getElementById("btn_borrar").style.visibility = "visible";
				}
			}
		}
	});

	var fecha = document.getElementById("fecha_modal_" + id_resultado).value;
	document.getElementById("modal_title").innerHTML = responsable + ' (' + fecha + ')';
	document.getElementById("modal_subtitle").innerHTML = nombre_resultado;
	document.getElementById("id_resultado_modal").innerHTML = id_resultado;
	document.getElementById("msj").style.visibility = "hidden";
	document.getElementById("msj").innerHTML = '';
	$('#msj_observ').text('');


	$('#modal_archivos').modal();
}

function borrarOpcion(){
	$('#msj').text('');
	var id_resultado = $('#id_resultado_modal').text();

	if($('#btn_borrar').attr('data-cl') == 1){
		$('#btn_borrar').text('¿Desea eliminar el archivo?');
		$('#btn_borrar').attr('data-cl', 8);
		return;
	}
	if($('#btn_borrar').attr('data-cl') == 8){
		var archivo = $('#mySelect option:selected').val();

		$.ajax({
			url: "eliminar-archivo",
			data: {
				archivo: archivo,
				id_resultado: id_resultado,
			},
			type: "POST",
			dataType: "json",
			success: function(respuesta){
				// $('#eF_'+id_resultado).val(respuesta);
				if(respuesta == true){

					$('#mySelect option:selected').remove();
					$('#eF_'+id_resultado).val(respuesta);
					document.getElementById("msj").style.visibility = "visible";
					document.getElementById("msj").style.color = "green";
					document.getElementById("msj").innerHTML = 'Borrado de forma exitosa';
					$('#btn_borrar').attr('data-cl', 1);
					$('#btn_borrar').html('<i aria-hidden="true" class="fa fa-trash"></i>');
				} else {
					$('#mySelect option:selected').remove();
					$('#btn_borrar').attr('data-cl', 1);
					$('#btn_borrar').html('<i aria-hidden="true" class="fa fa-trash"></i>');
				}

				// $('#mySelect').children().each(function(){
				// 	if($(this).val() == files[i].name){
				// 		reader.onload = SaveLoadedFiles(i);
				// 		reader.readAsDataURL(file);
				// 	}
				// });

				if($('#mySelect').children().length() <= 0){
					document.getElementById("mySelect").style.visibility = "hidden";
				}
			},
			error:function(jqXHR, textStatus, errorThrown){
				// var err = JSON.stringify( xhr.responseText );
				// swal("¡Guardado erroneo!", "Ocurrio un error al intentar guardar el archivo.", "error");
				document.getElementById("msj").style.visibility = "visible";
				document.getElementById("msj").style.color = "red";
				document.getElementById("msj").innerHTML = 'Error en la funcion '+jqXHR.status+' ' + errorThrown +' '+jqXHR.responseText;
			}
		});
	}
}

function abrirImg(){
	var archivo = $('#mySelect option:selected').val();
	var id_resultado = $('#id_resultado_modal').text();
	document.getElementById("msj").style.visibility = "hidden";
	var w = null;

	$.ajax({
				url: 'abrir-img',
				type: 'POST',
				data: {
						nombre_arch : archivo, id_resultado : id_resultado
				},
				success: function (data) {
					if(data != false){

						var w = window.open(data, "_blank");
						w.document.title = 'Archivos Hiker';

						w.addEventListener('load', function() {

							$(w.document).find('head').append(`<link rel="apple-touch-icon" sizes="57x57" href="/images/favicon/apple-icon-57x57.png">
					    <link rel="apple-touch-icon" sizes="60x60" href="/images/favicon/apple-icon-60x60.png">
					    <link rel="apple-touch-icon" sizes="72x72" href="/images/favicon/apple-icon-72x72.png">
					    <link rel="apple-touch-icon" sizes="76x76" href="/images/favicon/apple-icon-76x76.png">
					    <link rel="apple-touch-icon" sizes="114x114" href="/images/favicon/apple-icon-114x114.png">
					    <link rel="apple-touch-icon" sizes="120x120" href="/images/favicon/apple-icon-120x120.png">
					    <link rel="apple-touch-icon" sizes="144x144" href="/images/favicon/apple-icon-144x144.png">
					    <link rel="apple-touch-icon" sizes="152x152" href="/images/favicon/apple-icon-152x152.png">
					    <link rel="apple-touch-icon" sizes="180x180" href="/images/favicon/apple-icon-180x180.png">
					    <link rel="icon" type="image/png" sizes="192x192"  href="/images/favicon/android-icon-192x192.png">
					    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon/favicon-32x32.png">
					    <link rel="icon" type="image/png" sizes="96x96" href="/images/favicon/favicon-96x96.png">
					    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon/favicon-16x16.png">
					    <link rel="manifest" href="/images/favicon/manifest.json">
					    <meta name="msapplication-TileColor" content="#ffffff">
					    <meta name="msapplication-TileImage" content="/images/favicon/ms-icon-144x144.png">
					    <meta name="theme-color" content="#ffffff">
							<title>Archivos Hiker</title>
							`);
						});

						// $(w.document).find('body')
						w.document.close();

						// var w2 =

/*
						w = window.open();
						w.document.write(`<html><head><title>${'olasdfo'}</title></head><body>
						<embed id="plugin" width="100%" height="100%" src="${data}"><script>
						</script></body></html>`);

						$(w.document).find('head').append(`<link rel="apple-touch-icon" sizes="57x57" href="/images/favicon/apple-icon-57x57.png">
						<link rel="apple-touch-icon" sizes="60x60" href="/images/favicon/apple-icon-60x60.png">
						<link rel="apple-touch-icon" sizes="72x72" href="/images/favicon/apple-icon-72x72.png">
						<link rel="apple-touch-icon" sizes="76x76" href="/images/favicon/apple-icon-76x76.png">
						<link rel="apple-touch-icon" sizes="114x114" href="/images/favicon/apple-icon-114x114.png">
						<link rel="apple-touch-icon" sizes="120x120" href="/images/favicon/apple-icon-120x120.png">
						<link rel="apple-touch-icon" sizes="144x144" href="/images/favicon/apple-icon-144x144.png">
						<link rel="apple-touch-icon" sizes="152x152" href="/images/favicon/apple-icon-152x152.png">
						<link rel="apple-touch-icon" sizes="180x180" href="/images/favicon/apple-icon-180x180.png">
						<link rel="icon" type="image/png" sizes="192x192"  href="/images/favicon/android-icon-192x192.png">
						<link rel="icon" type="image/png" sizes="32x32" href="/images/favicon/favicon-32x32.png">
						<link rel="icon" type="image/png" sizes="96x96" href="/images/favicon/favicon-96x96.png">
						<link rel="icon" type="image/png" sizes="16x16" href="/images/favicon/favicon-16x16.png">
						<link rel="manifest" href="/images/favicon/manifest.json">
						<meta name="msapplication-TileColor" content="#ffffff">
						<meta name="msapplication-TileImage" content="/images/favicon/ms-icon-144x144.png">
						<meta name="theme-color" content="#ffffff">`);
						w.document.close();
*/


					} else {
						document.getElementById("msj").style.visibility = "visible";
						document.getElementById("msj").style.color = "red";
						document.getElementById("msj").innerHTML = 'No se encontró el archivo';
					}

				}
		});

		setTimeout(function(){
			$.ajax({
						url: 'hash-name',
						type: 'POST',
						data: {
								nombre_arch : archivo, id_resultado : id_resultado
						},
						success: function (data) {
							if(data != false){
								console.log('Cambiado exitoso');
							} else {
								console.log('Error');
							}

						}
				});
		 }, 3000);
}
