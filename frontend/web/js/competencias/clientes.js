$(document).ready(function() {

	var id_nuevo_valor = 1;

	$('.btn_nueva_fila').on('click', function() {
		var id_area = $(this).data('id_area');
		var nombre = $(this).data('nombre');
		var fila = ''+
			'<div id="nueva_fila_'+id_nuevo_valor+'" class="row">'+
				'<div class="col-lg-8">'+
					'<div class="form-group">'+
						'<div class="input-group">'+
			                '<div class="input-group-prepend">'+
		                  		'<button class="btn btn-danger" type="button" onclick="eliminarNuevaFila('+id_nuevo_valor+');"><i class="fa fa-times"></i></button>'+
			                '</div>'+
		              		'<input type="text" class="form-control" name="nueva_competencia['+id_area+']['+id_nuevo_valor+']" value="" />'+
		              	'</div>'+
					'</div>'+
				'</div>'+
				'<div class="col-lg-4 text-center">'+
					'<div class="row mt-2 encabezado_calificar">'+
						'<div class="col-lg-3">'+
							'<div class="icheck-material-warning">'+
					            '<input type="radio" id="nuevo_radio_'+id_area+'_1_'+id_nuevo_valor+'" class="radio_pregunta radio_'+id_area+'" name="nuevo_valor['+id_area+']['+id_nuevo_valor+']" value="1" />'+
					            '<label for="nuevo_radio_'+id_area+'_1_'+id_nuevo_valor+'"></label>'+
					        '</div>'+
						'</div>'+
						'<div class="col-lg-3">'+
							'<div class="icheck-material-warning">'+
					            '<input type="radio" id="nuevo_radio_'+id_area+'_2_'+id_nuevo_valor+'" class="radio_pregunta radio_'+id_area+'" name="nuevo_valor['+id_area+']['+id_nuevo_valor+']" value="2" />'+
					            '<label for="nuevo_radio_'+id_area+'_2_'+id_nuevo_valor+'"></label>'+
					        '</div>'+
						'</div>'+
						'<div class="col-lg-3">'+
							'<div class="icheck-material-warning">'+
					            '<input type="radio" id="nuevo_radio_'+id_area+'_4_'+id_nuevo_valor+'" class="radio_pregunta radio_'+id_area+'" name="nuevo_valor['+id_area+']['+id_nuevo_valor+']" value="4" />'+
					            '<label for="nuevo_radio_'+id_area+'_4_'+id_nuevo_valor+'"></label>'+
					        '</div>'+
						'</div>'+
						'<div class="col-lg-3">'+
							'<div class="icheck-material-warning">'+
					            '<input type="radio" id="nuevo_radio_'+id_area+'_5_'+id_nuevo_valor+'" class="radio_pregunta radio_'+id_area+'" name="nuevo_valor['+id_area+']['+id_nuevo_valor+']" value="5" />'+
					            '<label for="nuevo_radio_'+id_area+'_5_'+id_nuevo_valor+'"></label>'+
					        '</div>'+
						'</div>'+
					'</div>'+
				'</div>'+
			'</div>';
		$('#contenedor_respuestas_'+id_area).append(fila);
		id_nuevo_valor++;
	});
});

function eliminarFila(id){
	$.ajax({
        url: 'eliminar-competencia',
        type: 'POST',
        data: {
            id: id,
        },
        success: function (data) {
        	if(data.borrado == '1')
            	$('#fila_'+id).remove();
        }
    });
}

function eliminarNuevaFila(id){
	$('#nueva_fila_'+id).remove();
}