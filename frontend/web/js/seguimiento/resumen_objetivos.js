$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Objetivos estratégicos');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Objetivos estratégicos</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/seguimiento/calendario">Objetivos</a></li>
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
				url: 'obtener-objetivos',
				type: 'POST',
				data: {
						id_responsable: $(select).val(),
				},
				beforeSend: function(){
					$('#contenedor_resumen').html('');
				},
				success: function (data) {
					var filas_objetivo = '';
					for (var i = 0; i < data.objetivos.length; i++) {
						filas_objetivo += ''
							+'<tr>'
								+'<td>'+data.objetivos[i]['objetivo']+'</td>'
								+'<td>'+data.objetivos[i]['indicador']+'</td>'
								+'<td>'+data.objetivos[i]['responsable']+'</td>'
								+'<td>'+data.objetivos[i]['grave']+'</td>'
								+'<td>'+data.objetivos[i]['normal']+'</td>'
								+'<td>'+data.objetivos[i]['excelente']+'</td>'
							+'</tr>';
					}

					filas_objetivo += ''
							+'<tr class="fila_total">'
								+'<td class="text-right" colspan="3"><b>Total</b></td>'
								+'<td>'+data.general_graves+'</td>'
								+'<td>'+data.general_normales+'</td>'
								+'<td>'+data.general_excelentes+'</td>'
							+'</tr>';

					$('#contenedor_resumen').html(filas_objetivo);
				}
		});

	$('#grafica_grave').easyPieChart({
		easing: 'easeOutBounce',
		barColor : 'rgba(235, 80, 118)',
		lineWidth: 10,
		trackColor : 'rgba(87, 87, 87)',
		scaleColor: false,
		onStep: function(from, to, percent) {
			$(this.el).find('.w_percent').text(Math.round(percent));
		}
 	});

 	$('#grafica_normal').easyPieChart({
		easing: 'easeOutBounce',
		barColor : 'rgba(251, 165, 64)',
		lineWidth: 10,
		trackColor : 'rgba(87, 87, 87)',
		scaleColor: false,
		onStep: function(from, to, percent) {
			$(this.el).find('.w_percent').text(Math.round(percent));
		}
 	});

 	$('#grafica_excelente').easyPieChart({
		easing: 'easeOutBounce',
		barColor : 'rgba(2, 186, 90)',
		lineWidth: 10,
		trackColor : 'rgba(87, 87, 87)',
		scaleColor: false,
		onStep: function(from, to, percent) {
			$(this.el).find('.w_percent').text(Math.round(percent));
		}
 	});

	$('#select_usuarios').change(function(){
		var select = this;
		$.ajax({
	        url: 'obtener-objetivos',
	        type: 'POST',
	        data: {
	            id_responsable: $(select).val(),
	        },
	        beforeSend: function(){
	        	$('#contenedor_resumen').html('');
	        },
	        success: function (data) {
	        	var filas_objetivo = '';
        		for (var i = 0; i < data.objetivos.length; i++) {
		        	filas_objetivo += ''
		        		+'<tr>'
		        			+'<td>'+data.objetivos[i]['objetivo']+'</td>'
		        			+'<td>'+data.objetivos[i]['indicador']+'</td>'
									+'<td>'+data.objetivos[i]['responsable']+'</td>'
		        			+'<td>'+data.objetivos[i]['grave']+'</td>'
		        			+'<td>'+data.objetivos[i]['normal']+'</td>'
		        			+'<td>'+data.objetivos[i]['excelente']+'</td>'
		        		+'</tr>';
	        	}

	        	filas_objetivo += ''
		        		+'<tr class="fila_total">'
		        			+'<td class="text-right" colspan="3"><b>Total</b></td>'
		        			+'<td>'+data.general_graves+'</td>'
		        			+'<td>'+data.general_normales+'</td>'
		        			+'<td>'+data.general_excelentes+'</td>'
		        		+'</tr>';

	        	$('#contenedor_resumen').html(filas_objetivo);
	        }
	    });
	});
});
