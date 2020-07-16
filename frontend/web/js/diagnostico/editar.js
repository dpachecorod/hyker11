$(document).ready(function() {
	$('.radio_pregunta').change(function(){
		var id_con = $(this).attr('id');
		var id_sep = id_con.split('_');
		var porcentaje = 0;
		var total_preguntas = $('#total_preguntas').val();
		var preguntas_contestadas = $('.radio_pregunta:checked').length;
		porcentaje = (preguntas_contestadas * 100) / total_preguntas;
		$('#porcentaje_numerico').html(porcentaje.toFixed(2)+' %');              
		$('#barra_progreso').attr('style', 'width:'+porcentaje+'%');     

		if(porcentaje >= 100){
			$('#btn_guardar').removeAttr("disabled");
		}

		var total_preguntas_seccion = $('.radio_'+id_sep[1]).length;
		var total_respuestas_seccion = $('.radio_'+id_sep[1]+':checked').length;
		if(total_preguntas_seccion == (total_respuestas_seccion * 5)){
			$('#btn_guardar_'+id_sep[1]).removeAttr("disabled");
		}
    });

    $('.header_seccion').click(function(){
		$('.page-title').html($(this).find('button').html());
		$('.breadcrumb-item.active').html($(this).find('button').html());
	});
});