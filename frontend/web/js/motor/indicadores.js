$(document).ready(function() {

	$('.btn_nuevo_indicador').on('click', function() {
		var id_area = $(this).data('id_area');
		var nombre = $(this).data('nombre');
		$('#campo_indicador').val('');
		$('#titulo_nuevo').html('Agregar indicador para ' + nombre);
		$('#id_area_indicador').val(id_area);
	    $('#modalNuevoIndicador').modal('show');
	});

	$('.btn_agregar_indicador').on('click', function() {
		var indicador = $('#campo_indicador').val();
		var id_area = $('#id_area_indicador').val();

		var total_indicadores = $('.indicador_'+id_area).length + 1;

		var contenido = '<div class="col-sm-12 col-md-4">'
		  					+'<div class="icheck-material-primary">'
								+'<input type="checkbox" class="indicador_'+id_area+' check_indicador" id="indicador_'+id_area+'_'+total_indicadores+'" name="indicador['+id_area+'][]" value="0_'+indicador+'"/>'
								+'<label for="indicador_'+id_area+'_'+total_indicadores+'">'+indicador+'</label>'
							+'</div>'
							+'<input type="checkbox" class="oculto_'+id_area+' d-none" id="oculto_'+id_area+'_'+total_indicadores+'" name="oculto['+id_area+'][]" value="0" />'
						+'</div>';

		$('#contenedor_indicadores_' + id_area).append(contenido);


		$('#modalNuevoIndicador').modal('hide');
		$('#campo_indicador').val('');
	});

	var touchtime = 0;
	var delay = 400;
	var action = null;
	$('#tabe-13').on('click', '.check_indicador', function() {
		var checkbox = $(this);
		var id_check_sep = checkbox.attr('id').split('_');

	  	if((new Date().getTime() - touchtime) < delay){
	     	clearTimeout(action)

	     	if($(this).parent().hasClass('check_primero_1')){
		     	checkbox.parent().removeClass('check_primero_1');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).val('0');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).prop('checked', true);
				}else{
					$('.oculto_'+ id_check_sep[1]).val('0');
					$.each($('.indicador_'+ id_check_sep[1] +':checked'), function(){
			            console.log($(this).attr('id'));
			            $(this).parent().removeClass('check_primero_1');
			        });
					checkbox.prop('checked', true);
					checkbox.parent().addClass('check_primero_1');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).val('1');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).prop('checked', true);
				}

	     	touchtime=0;
	  	}else{
     		touchtime = new Date().getTime();
     		action = setTimeout(function(){
				if(!checkbox.is(':checked')){
					checkbox.parent().removeClass('check_primero_1');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).val('0');
					$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).prop('checked', false);
				}
				$('#oculto_'+ id_check_sep[1] + '_' + id_check_sep[2]).prop('checked', checkbox.is(':checked'));
     		},delay);
	  	}
	});
});

function myFunction() {
  var total_amarillos = 0;
	var total_areas = document.getElementById("cont_areas").value;

  $('.check_indicador').each(function(index, value) {
			if($(this).css('background-color') == 'rgb(239, 202, 20)'){
				total_amarillos++;
			}
	});

  if(total_amarillos != total_areas ){
    $("#indicadoresModal").modal('show');
    document.getElementById('lblSB').innerHTML = 'Cada área debe tener un indicador en amarillo.';
  } else {
      document.getElementById("indicadoresForm").submit();
  }
}

function sendData() {
	document.getElementById("indicadoresForm").submit();
}
