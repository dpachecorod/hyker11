$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Objetivos estratégicos');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Objetivos estratégicos</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/seguimiento/seguimiento">Resultados clave</a></li>
									<li class="breadcrumb-item active">Resúmen</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/seguimiento" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-check-square-o"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/seguimiento" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-check-square-o mr-1"></i>Resultados Clave
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs

	var select = document.getElementById("select_usuarios");
	$.ajax({
				url: 'obtener-resultados',
				type: 'POST',
				data: {
						id_responsable: $(select).val(),
				},
				beforeSend: function(){
					$('#contenedor_resumen').html('');
				},
				success: function (data) {
					var filas_resultado = '';
					let cont = 0;
					let porcentaje = 0;
					console.log(data.resultados.length);
					for (var i = 0; i < data.resultados.length; i++) {
						let resul = null;
					( data.resultados[i]['estatus'] == 1) ? cont += 1 : cont = cont;
					( data.resultados[i]['estatus'] == 1 ) ? resul = 'Resuelto' : resul = 'Pendiente';
						filas_resultado += ''
							+'<tr>'
								+'<td>'+data.resultados[i]['num_obj']+'</td>'
								+'<td>'+data.resultados[i]['resultado']+'</td>'
								+'<td>'+data.resultados[i]['responsable']+'</td>'
								+'<td>'+data.resultados[i]['semana']+'</td>'
								+'<td>'+resul+'</td>'
							+'</tr>';
					}

					porcentaje = (Math.round(cont * 100) / data.resultados.length).toFixed(2);
					var pb = document.getElementById("pb_obj");
					pb.style.width = porcentaje + "%";
					$('#porcentaje_numero').text(`${porcentaje}%`);
					$('#contenedor_resumen').html(filas_resultado);

				}
		});

	$('#select_usuarios').change(function(){
		var select = this;
		$.ajax({
					url: 'obtener-resultados',
					type: 'POST',
					data: {
							id_responsable: $(select).val(),
					},
					beforeSend: function(){
						$('#contenedor_resumen').html('');
					},
					success: function (data) {
						var filas_resultado = '';
						// console.log(data);
						let cont = 0;
						let porcentaje = 0;
						for (var i = 0; i < data.resultados.length; i++) {
							let resul = null;
						( data.resultados[i]['estatus'] == 1) ? cont += 1 : cont = cont;
						( data.resultados[i]['estatus'] == 1) ? resul = 'Resuelto' : resul = 'Pendiente';

							filas_resultado += ''
								+'<tr>'
									+'<td>'+data.resultados[i]['num_obj']+'</td>'
									+'<td>'+data.resultados[i]['resultado']+'</td>'
									+'<td>'+data.resultados[i]['responsable']+'</td>'
									+'<td>'+data.resultados[i]['semana']+'</td>'
									+'<td>'+resul+'</td>'
								+'</tr>';
						}

						porcentaje = (Math.round(cont * 100) / data.resultados.length).toFixed(2);
						var pb = document.getElementById("pb_obj");
						pb.style.width = porcentaje + "%";
						$('#porcentaje_numero').text(`${porcentaje}%`);
						$('#contenedor_resumen').html(filas_resultado);
					}
			});
	});
});
