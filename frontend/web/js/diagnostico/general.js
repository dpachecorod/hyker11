$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Resultados');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Resultados</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/diagnostico/instrucciones">Diagnóstico empresarial</a></li>
									<li class="breadcrumb-item active">Resultados</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/diagnostico/resultado?id=${ $('#id_diagnostico').val() }" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-user mr-1"></i>
										</a> `;
		if ($('#t_c').val() == '1') {
			tags +=     ` <a href="/diagnostico/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>
										</a> `;
		}
		tags +=		`	</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/diagnostico/resultado?id=${ $('#id_diagnostico').val() }" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-user mr-1"></i>Resúmen personal
										</a> `;
			if ($('#t_c').val() == '1') {
				tags +=   ` <a href="/diagnostico/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Reporte General
										</a> `;
			}
		tags +=		`	</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs




	$('.easy-dash-chart').easyPieChart({
		easing: 'easeOutBounce',
		barColor : '#d87615',
		lineWidth: 10,
		trackColor : 'rgba(87, 87, 87)',
		scaleColor: false,
		onStep: function(from, to, percent) {
			$(this.el).find('.w_percent').text(Math.round(percent));
		}
 	});

 	$.ajax({
		url: 'obtener-datos-graficas-general',
		type: 'POST',
    	data: {
			id_usuario: '0'
		},
		success: function(data){
			var labels_secciones = [];
			var iniciales_secciones = [];
			var colores_secciones = [];
			var valores_secciones = [];
			var bordes_secciones = [];
			var colores_disponibles = ["#d87615", "#191919", "#ecc342", "#007bff", "#b36d8e", "#8e805f", "#02ba5a", "#dc3545", "#ffc107", "#ffffff"];
			for (var i = 0; i < data.secciones.length; i++) {
				labels_secciones.push(data.secciones[i]['nombre']);
				iniciales_secciones.push(data.secciones[i]['iniciales']);
				colores_secciones.push(colores_disponibles[i]);
				valores_secciones.push(data.secciones[i]['valor']);
				bordes_secciones.push(0);
			}

			var ctx = document.getElementById("polarChart").getContext('2d');
			var myChart = new Chart(ctx, {
				type: 'polarArea',
				data: {
					labels: labels_secciones,
					datasets: [{
						backgroundColor: colores_secciones,
						data: valores_secciones,
						borderWidth: bordes_secciones
					}]
				},
				options: {
				   legend: {
					 position :"right",
					 display: true,
					    labels: {
						  fontColor: '#000',
						  boxWidth:15
					   }
					},
					scale: {
						ticks: {
				      		display: false
					   	},
					  	gridLines: {
					   		color: "rgba(0, 0, 0, 0.12)"
					 	},
					}
			   	}
			});
		}
	});

	$('#select_usuarios').on('change', function(){
		var id_usuario = $(this).val();

		$.ajax({
			url: 'obtener-datos-graficas-general',
			type: 'POST',
	    	data: {
				id_usuario: id_usuario
			},
			beforeSend: function(){
	            $('#polarChart').remove();
	  			$('#contenedor_canvas').append('<canvas id="polarChart"><canvas>');
	  			$('#mini_grafica').data('percent', 0);
	        },
			success: function(data){
				console.log(data);
				var labels_secciones = [];
				var iniciales_secciones = [];
				var colores_secciones = [];
				var valores_secciones = [];
				var bordes_secciones = [];
				var colores_disponibles = ["#d87615", "#191919", "#ecc342", "#007bff", "#b36d8e", "#8e805f", "#02ba5a", "#dc3545", "#ffc107", "#ffffff"];
				if(data.secciones.length > 0){
					for (var i = 0; i < data.secciones.length; i++) {
						labels_secciones.push(data.secciones[i]['nombre']);
						iniciales_secciones.push(data.secciones[i]['iniciales']);
						colores_secciones.push(colores_disponibles[i]);
						valores_secciones.push(data.secciones[i]['valor']);
						bordes_secciones.push(0);

						$('#contenedor_seccion_'+data.secciones[i]['id']).html(data.secciones[i]['valor']+'%');
						$('#grafico_seccion_'+data.secciones[i]['id']).css('width', data.secciones[i]['valor']+'%');
					}
				}else{
					$('.contenedor_seccion').each(function(index){
						$(this).html('0 %');
					});

					$('.grafico_seccion').each(function(index){
						$(this).css('width', '0%');
					});
				}

				var ctx = document.getElementById("polarChart").getContext('2d');
				var myChart = new Chart(ctx, {
					type: 'polarArea',
					data: {
						labels: labels_secciones,
						datasets: [{
							backgroundColor: colores_secciones,
							data: valores_secciones,
							borderWidth: bordes_secciones
						}]
					},
					options: {
					   legend: {
						 position :"right",
						 display: true,
						    labels: {
							  fontColor: '#000',
							  boxWidth:15
						   }
						},
						scale: {
							ticks: {
					      		display: false
						   	},
						  	gridLines: {
						   		color: "rgba(0, 0, 0, 0.12)"
						 	},
						}
				   	}
				});

				$('#mini_grafica').data('percent', data.porcentaje_total);
				$('.easy-dash-chart').data('easyPieChart').update(
			        Math.round(data.porcentaje_total)
				);
				$('#descriptor_mini_grafica').html('% '+data.porcentaje_total+' de todas las secciones');
			}
		});
	});
});
