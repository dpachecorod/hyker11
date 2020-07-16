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

		var total_preguntas_seccion = $('.radio_'+id_sep[1]).length;
		var total_respuestas_seccion = $('.radio_'+id_sep[1]+':checked').length;
		if(total_preguntas_seccion == (total_respuestas_seccion * 5)){
			$('#btn_guardar_'+id_sep[1]).removeAttr("disabled");
		}

    });


	$('#btn_guardar').click(function(){
	    var total_preguntas = $('#total_preguntas').val();
			var preguntas_contestadas = $('.radio_pregunta:checked').length;
			if((total_preguntas - preguntas_contestadas) > 0){
				swal("Atención", "Tienes un total de " + (total_preguntas - preguntas_contestadas) +" preguntas por contestar aún.", "warning");
			}
	});
	//
	$('button.btn_diagn').click(function(){
	    var total_preguntas = $('#total_preguntas').val();
			var preguntas_contestadas = $('.radio_pregunta:checked').length;
			if((total_preguntas - preguntas_contestadas) > 0){
				swal("Atención", "Tienes un total de " + (total_preguntas - preguntas_contestadas) +" preguntas por contestar aún.", "warning");
			}
	});

	$('.header_seccion').click(function(){
		$('.page-title').html($(this).find('button').html());
		$('.breadcrumb-item.active').html($(this).find('button').html());
	});
});


// function sigSeccion(){
//     $.ajax({
//         url: 'sig-seccion',
//         type: 'POST',
//         success: function (data) {
// 					alert(data);
//         },
//     });
// }
