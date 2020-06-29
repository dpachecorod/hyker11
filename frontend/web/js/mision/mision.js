$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Misión');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Misión</h4>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/mision/reporte-mision" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-bar-chart mr-1"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/mision/reporte-mision" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



	$('.campo_pregunta').bind('keyup change', function(e) {
		var total_vacios = 0;
	    $('.campo_pregunta').each(function() {
		    if($(this).val() == ''){
		    	total_vacios++;
		    }
		});

	    if($('.campo_mision').html() == ''){
	    	total_vacios++;
	    }

		if(total_vacios > 0){
			$('#btn_guardar_continuar').prop('disabled', true);
			$('#btn_proposito').attr('href', 'javascript:void(0)');
		}else{
			$('#btn_guardar_continuar').removeAttr('disabled');
			$('#btn_proposito').attr('href', '/mision/proposito');
		}
	});

	$('#campo_mision').bind('keyup change', function(e) {
		var total_vacios = 0;
	    $('.campo_pregunta').each(function() {
		    if($(this).val() == ''){
		    	total_vacios++;
		    }
		});

	    if($.trim($('#campo_mision').val()) == ''){
	    	total_vacios++;
	    }

		if(total_vacios > 0){
			$('#btn_guardar_continuar').prop('disabled', true);
			$('#btn_proposito').attr('href', 'javascript:void(0)');
		}else{
			$('#btn_guardar_continuar').removeAttr('disabled');
			$('#btn_proposito').attr('href', '/mision/proposito');
		}
	});
});
