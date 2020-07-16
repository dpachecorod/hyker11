$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Objetivos estratégicos');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Objetivos estratégicos</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/seguimiento/calendario">Iniciativas</a></li>
									<li class="breadcrumb-item active">Resúmen</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-calendar"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-calendar mr-1"></i>Regresa a tu planeación
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



	var select = document.getElementById("select_usuarios");
	$.ajax({
				url: 'obtener-iniciativas',
				type: 'POST',
				data: {
						id_responsable: $(select).val(),
				},
				beforeSend: function(){
					$('#contenedor_resumen').html('');
				},
				success: function (data) {
					var filas_iniciativa = '';
					for (var i = 0; i < data.iniciativas.length; i++) {
						filas_iniciativa += ''
							+'<tr>'
								+'<td>'+data.iniciativas[i]['id_objetivo']+'</td>'
								+'<td>'+data.iniciativas[i]['iniciativa']+'</td>'
								+'<td>'+data.iniciativas[i]['resultados']+'</td>'
								+'<td>'
							+'<div class="media align-items-center">'
									+'<div class="media-body text-left">'
											+'<div class="progress-wrapper">'
													+'<div class="progress" style="height: 5px;">'
															+'<div class="progress-bar" style="width:'+data.iniciativas[i]['porcentaje']+'%"></div>'
													+'</div>'
											+'</div>'
									+'</div>'
							+'</div>'
								+'</td>'
								+'<td>'+data.iniciativas[i]['porcentaje']+' %</td>'
							+'</tr>';
					}

					filas_iniciativa += ''
							+'<tr class="fila_total">'
								+'<td class="text-right" colspan="2"><b>Total</b></td>'
								+'<td>'+data.general_cumplidos+'/'+data.general_resultados+'</td>'
								+'<td>'
							+'<div class="media align-items-center">'
									+'<div class="media-body text-left">'
											+'<div class="progress-wrapper">'
													+'<div class="progress" style="height: 5px;">'
															+'<div class="progress-bar" style="width:'+data.general_porcentaje+'%"></div>'
													+'</div>'
											+'</div>'
									+'</div>'
							+'</div>'
								+'</td>'
								+'<td>'+data.general_porcentaje+' %</td>'
							+'</tr>';

					$('#contenedor_resumen').html(filas_iniciativa);
				}
		});

	$('#select_usuarios').change(function(){
		var select = this;
		$.ajax({
	        url: 'obtener-iniciativas',
	        type: 'POST',
	        data: {
	            id_responsable: $(select).val(),
	        },
	        beforeSend: function(){
	        	$('#contenedor_resumen').html('');
	        },
	        success: function (data) {
	        	var filas_iniciativa = '';
        		for (var i = 0; i < data.iniciativas.length; i++) {
		        	filas_iniciativa += ''
		        		+'<tr>'
		        			+'<td>'+data.iniciativas[i]['id_objetivo']+'</td>'
		        			+'<td>'+data.iniciativas[i]['iniciativa']+'</td>'
		        			+'<td>'+data.iniciativas[i]['resultados']+'</td>'
		        			+'<td>'
								+'<div class="media align-items-center">'
								    +'<div class="media-body text-left">'
								        +'<div class="progress-wrapper">'
								            +'<div class="progress" style="height: 5px;">'
								                +'<div class="progress-bar" style="width:'+data.iniciativas[i]['porcentaje']+'%"></div>'
								            +'</div>'
								        +'</div>'
								    +'</div>'
								+'</div>'
		        			+'</td>'
		        			+'<td>'+data.iniciativas[i]['porcentaje']+' %</td>'
		        		+'</tr>';
	        	}

	        	filas_iniciativa += ''
		        		+'<tr class="fila_total">'
		        			+'<td class="text-right" colspan="2"><b>Total</b></td>'
		        			+'<td>'+data.general_cumplidos+'/'+data.general_resultados+'</td>'
		        			+'<td>'
								+'<div class="media align-items-center">'
								    +'<div class="media-body text-left">'
								        +'<div class="progress-wrapper">'
								            +'<div class="progress" style="height: 5px;">'
								                +'<div class="progress-bar" style="width:'+data.general_porcentaje+'%"></div>'
								            +'</div>'
								        +'</div>'
								    +'</div>'
								+'</div>'
		        			+'</td>'
		        			+'<td>'+data.general_porcentaje+' %</td>'
		        		+'</tr>';

	        	$('#contenedor_resumen').html(filas_iniciativa);
	        }
	    });
	});
});
