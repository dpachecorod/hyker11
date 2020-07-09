$(document).ready(function() {

	var total_check = 0;

	$('#tabe-12').on('click', '.check_area', function() {
		total_check = 0;
		$.each($('.check_area'), function(){
            if($(this).is(':checked')){
            	total_check++;
			}
        });
        if(total_check > 0){
					$('#btn_guardar_continuar').removeAttr('disabled');

					$('#a_indicadores').attr('href', '/motor/indicadores');
					$('#a_motor').attr('href', '/motor/motor');
				}else{
					$('#btn_guardar_continuar').prop('disabled', true);
					$('#a_indicadores').attr('href', '');
					$('#a_motor').attr('href', '');
				}
	});

	$('#btn_nueva_area').on('click', function() {
		$('#campo_area').val('');
	    $('#modalNuevaArea').modal('show');
	});

	$('#btn_guardar_area').on('click', function() {
		var nombre = $('#campo_area').val();
		$.ajax({
	        url: 'agregar-area',
	        type: 'POST',
	        data: {
	            nombre: nombre,
	        },
	        beforeSend: function(){

	        },
	        success: function (data) {
	            var contenido = '<div class="col-sm-12 col-md-4">'
				  					+'<div class="icheck-material-primary">'
										+'<input type="checkbox" class="check_area nueva_area" id="nueva_area_'+data.id+'" name="nuevas_areas[]" value="'+data.id+'"/>'
										+'<label for="nueva_area_'+data.id+'">'+nombre+'</label>'
									+'</div>'
								+'</div>';

				$('#contenedor_areas').append(contenido);
	        },
	        complete: function(data){
	            $('#modalNuevaArea').modal('hide');
	        }
	    });
	});


	var touchtime = 0;
	var delay = 400;
	var action = null;
	$('#tabe-12').on('click', '.check_area', function() {
		var checkbox = $(this);
		var id_check_sep = checkbox.attr('id').split('_');

	  	if((new Date().getTime() - touchtime) < delay){
	     	clearTimeout(action);

	     	if(checkbox.hasClass('nueva_area')){
	     		//Eliminar
	     		$.ajax({
			        url: 'eliminar-area',
			        type: 'POST',
			        data: {
			            id: id_check_sep[2],
			        },
			        success: function (data) {
		            	if(data.eliminado == '1'){
			            	checkbox.parent().parent().remove();

			            	Lobibox.notify('success', {
			                    pauseDelayOnHover: true,
			                    size: 'mini',
			                    rounded: true,
			                    delayIndicator: false,
			                    icon: 'fa fa-check-circle',
			                    continueDelayOnInactiveTab: false,
			                    position: 'top right',
			                    msg: 'Área eliminada.'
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
			                    msg: 'Error al eliminar.'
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
                    msg: 'No puedes eliminar un área precargada'
                });
	     	}

     		console.log('a');

	     	touchtime=0;
	  	}else{
     		touchtime = new Date().getTime();
     		action = setTimeout(function(){
				console.log('d');
     		},delay);
	  	}
	});
});
