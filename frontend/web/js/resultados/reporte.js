$(document).ready(function() {

	// <a href="../reporte_individual.php?id=18" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Reporte');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Reporte</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/resultados/reporte">Resultados</a></li>
									<li class="breadcrumb-item active">Reporte</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<h5 id="msj" style="visibility: hidden"></h5>
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-file-pdf-o"></i>
										</a> `;
		if ($('#id_tipo_cliente').val() == '1') {
			tags += `			<a href="/resultados/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group"></i>
										</a>`;
		}
	  tags += `		</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<h5 id="msj" style="visibility: hidden"></h5>
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte
										</a>`;
		if ($('#id_tipo_cliente').val() == '1') {
			tags += `			<a href="/resultados/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Reporte general
										</a>`;
		}
	  tags += `		</div>
						</div>
				</div>`;
	}

	$('#id_tipo_cliente').after(tags);
	// Aquí termina el código para sustituir breadcrumbs



	let bandera_PDF = 0;

	$('.easy-dash-chart').easyPieChart({
		easing: 'easeOutBounce',
		barColor : '#d87615',
		lineWidth: 10,
		trackColor : 'rgba(87, 87, 87)',
		scaleColor: false,
		onStep: function(from, to, percent) {
			$(this.el).find('.w_percent').text(Math.round($('#porcentaje_p').val()));
		}
 	});


	// GRÁFICA COMPETENCIAS
	$.ajax({
    url: 'obtener-datos-graficas-compet',
    type: 'POST',
      data: {

    },
    success: function(data){

      var datos = [];
      var y_keys = [];
      var y_labels = [];
      var y_colors = [];

      for (var i = 0; i < data.valores.length; i++) {
        y_keys.push(data.valores[i]['key']);
        y_labels.push(data.valores[i]['label']);
        y_colors.push(data.valores[i]['color']);
      }

      for (var i = 0; i < data.competencias.length; i++) {
        var arr_datos = {nombre: data.competencias[i]['nombre'], empresa: data.competencias[i]['empresa']};
        for (var j = 0; j < data.competencias[i]['total_com']; j++) {
          arr_datos['com_'+j] = data.competencias[i]['com_'+j];
        }
        datos.push(arr_datos);
      }

      var chart = Morris.Area({
        element: 'line-chart',
        behaveLikeLine: true,
          ymax: 5,
            ymin: 0,
          gridIntegers: true,
          yLabelFormat: function(y){return y != Math.round(y)? Math.round(y) :y;},
        parseTime: false,
        data: datos,
        xkey: 'nombre',
        ykeys: y_keys,
        labels: y_labels,
        lineColors: y_colors,
        resize: true,
        gridTextColor : "#000",
        fillOpacity: 0.1,
        hideHover: 'always'
      });

      chart.options.labels.forEach(function(label, i){
          var legendlabel = $(`<div class="col">
																	<i class="fa fa-circle mr-2" style="color:${ chart.options.lineColors[i] }"></i>${ label }
																</div>`);
          $('#legend').append(legendlabel);
      })
    },
    complete: function(data){
			bandera_PDF++;
    }
  });


 	$.ajax({
		url: 'obtener-datos-graficas',
		type: 'POST',
    	data: {
			id_diagnostico: $('#id_diagnostico').val()
		},
		success: function(data){
			var labels_secciones = [];
			var iniciales_secciones = [];
			var colores_secciones = [];
			var valores_secciones = [];
			var bordes_secciones = [];
			var colores_disponibles = ["#d87615", "#191919", "#ecc342", "#007bff", "#b36d8e", "#8e805f", "#02ba5a", "#dc3545", "#ffc107", "#ffffff"];
			for (var i = 0; i < data.secciones.length; i++) {
				labels_secciones.push(data.secciones[i]['nombre']+' ('+data.secciones[i]['valor']+'%)');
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
					responsive: true,
    				maintainAspectRatio: false,
				   	legend: {
					 position :"right",
					 display: true,
					    labels: {
						  fontColor: '#000',
						  boxWidth:15
					   }
					},
					scales: {
			            yAxes: [{
			                ticks: {
			                	min: 0,
            					max: 100,
			                    // Include a dollar sign in the ticks
			                    callback: function(value, index, values) {
			                    	var resultado = value - (index * 10);
			                        return resultado < 0 ? resultado * -1 : resultado;
			                    }
			                }
			            }]
			        }
			   	}
			});
		},
		complete: function(data){
	      let total_height = 0;

	      var src_img_logo = $('#primer_logo').attr('src');
	      var src_img_logo_2 = $('#segundo_logo').attr('src');

	      total_height += $('table').outerHeight(true) + 20;

	      var contador_encabezados = 1;
				let bandera_table = 0;
	      $('.fila_reporte').each(function(){

					if($(this).attr("class") == "fila_reporte mb-3"){
						console.log('cambio fila');
						if(bandera_table == 0){
							console.log('entró bandera');

							total_height = 0;
							total_height += $('table').outerHeight(true) + 20;

							bandera_table = 1;
						}
					}

	        total_height += $(this).outerHeight(true);

	        $(this).attr('data-dui', total_height);

	        if (total_height >= 1000) {
						console.log('ENTRÓ');
	          $(this).before(`<div class="html2pdf__page-break"></div>
														<table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_${ contador_encabezados }">
															<tr>
																<td class="title text-left p-0">
																	<img src="${ src_img_logo }" style="max-height:50px;">
																</td>
																<td class="title text-right p-0">
																	<img src="${ src_img_logo_2 }" style="width:100%; max-width:100px;">
																</td>
															</tr>
														</table>`);
	          total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
	          $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
	          $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
	          $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
	          total_height += $(this).outerHeight(true);
	          contador_encabezados++;
	        }
	      });


				// Análisis del entorno
				total_height = 0;

				total_height += $('.tb2').outerHeight(true) + 20;

			  var contador_secciones = [0, 0, 0, 0];

			  var contador_actual = 0;

			  var contador_encabezados = 1;
			  $('.fila_respuesta').each(function(){
			    console.log(total_height);
			    var class_sep = $(this).attr('class').split(/\s+/);
			    var numero_actual = class_sep[0].substr(class_sep[0].length - 1);
			    if(contador_actual == 0){
			      contador_actual = numero_actual;
			    }else{
			      if(contador_actual != numero_actual){
			        contador_actual = numero_actual;
			      }
			    }

			    if(contador_secciones[contador_actual - 1] == 0){
			      contador_secciones[contador_actual - 1] = 1;
			      total_height += $('#encabezado_'+contador_actual).outerHeight(true);
			    }

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).prepend('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });


				// FODA
				total_height = 0;

			  total_height += $('.tb3').outerHeight(true) + 20;

			  var contador_secciones = [0, 0, 0, 0];

			  var contador_actual = 0;

			  var contador_encabezados = 1;
			  $('.fila_respuesta_f').each(function(){
			    var class_sep = $(this).attr('class').split(/\s+/);
			    var numero_actual = class_sep[0].substr(class_sep[0].length - 1);
			    if(contador_actual == 0){
			      contador_actual = numero_actual;
			    }else{
			      if(contador_actual != numero_actual){
			        contador_actual = numero_actual;
			      }
			    }

			    if(contador_secciones[contador_actual - 1] == 0){
			      contador_secciones[contador_actual - 1] = 1;
			      total_height += $('#encabezado_'+contador_actual).outerHeight(true);
			      total_height += $('#encabezado_cabezales_'+contador_actual).outerHeight(true);
			    }

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			  });


				// COMPETENCIAS CENTRALES
				total_height = 0;

	      total_height += $('.tb4').outerHeight(true) + 20;

	      var contador_encabezados = 1;
	      $('.fila_reporte_comp').each(function(){

	        total_height += $(this).outerHeight(true);

	        $(this).attr('data-dui', total_height);

	        if (total_height >= 1010) {
	          $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
	          total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
	          $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
	          $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
	          $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
	          $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
	          total_height += $(this).outerHeight(true);
	          contador_encabezados++;
	        }
	      });


				// MISIÓN
				total_height = 0;

			  total_height += $('.tb5').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_mision').each(function(){

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			  });

				// VISIÓN
				total_height = 0;

			  total_height += $('.tb6').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_vision').each(function(){

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			  });


				// MOTOR ECONÓMICO
				total_height = 0;

			  total_height += $('.tb6').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_me').each(function(){

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 990) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			  });

				// CANVAS FUTURO
				total_height = 0;

			  total_height += $('.tb8').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_cf').each(function(){
			    // console.log(total_height);

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1050) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });


				//OBJETIVOS ESTRATÉGICOS
				total_height = 0;

			  total_height += $('.tb9').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_oe').each(function(){
			    // console.log(total_height);

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1100) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });


				//SEGUIMIENTO DE OBJETIVOS
				total_height = 0;

			  total_height += $('#contador_encabezados_objetivos').outerHeight(true) + 20;

			  var contador_encabezados = 1;
			  $('.fila_reporte_objetivos').each(function(){
			    // console.log(total_height);

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });

			  total_height = $('#contador_encabezados_iniciativas').outerHeight(true) + 20;

			  $('.fila_reporte_iniciativas').each(function(){
			    // console.log(total_height);

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });

			   total_height = $('#contador_encabezados_resultados').outerHeight(true) + 20;

			  $('.fila_reporte_resultados').each(function(){
			    // console.log(total_height);

			    total_height += $(this).outerHeight(true);

			    $(this).attr('data-dui', total_height);

			    if (total_height >= 1010) {
			      $(this).before('<div class="html2pdf__page-break"></div><table class="mt-5 mb-3" style="height: 60px;" id="contador_encabezados_'+contador_encabezados+'"><tr><td class="title text-left p-0"><img src="'+src_img_logo+'" style="max-height:50px;"></td><td class="title text-right p-0"><img src="'+src_img_logo_2+'" style="width:100%; max-width:100px;"></td></tr></table>');
			      total_height = $('#contador_encabezados_'+contador_encabezados).outerHeight(true);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-dui', total_height);
			      $('#contador_encabezados_'+contador_encabezados).attr('data-ht', $('#contador_encabezados_'+contador_encabezados).height());
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mt', $('#contador_encabezados_'+contador_encabezados).css('margin-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-mb', $('#contador_encabezados_'+contador_encabezados).css('margin-bottom'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pt', $('#contador_encabezados_'+contador_encabezados).css('padding-top'));
			      $('#contador_encabezados_'+contador_encabezados).attr('data-pb', $('#contador_encabezados_'+contador_encabezados).css('padding-bottom'));
			      total_height += $(this).outerHeight(true);
			      contador_encabezados++;
			    }
			    // console.log(total_height);
			  });

				bandera_PDF++;
	    }
	});

	// FUNCIÓN QUE AÑADE LAS LÍNEAS DEL GRÁFICO DE PROPÓSITO EN (MISIÓN Y PROPÓSITO)
	// se le añade un timer para que haga las líneas hasta que todas las demás secciones
	// hayan sido agregadas.
	lines();

	function lines(){
		// se tiene una bandera de los gráficos (lo que más tarda en cargar), al cumplirse
		// se añaden las líneas, si no, se espera un segundo (timeout)
		if (bandera_PDF == 2) {
			// REPORTE PROPÓSITO (JS plantilla_2/plugins/connect/ingLine, modificar top)
			var mySVG = $('#prueba5').connect4();

			$('.campo_texto').each(function() {
			  var id_conjunto = $(this).attr('id');
			  var id_sep = id_conjunto.split('_');
			  var id = id_sep[1];
			  var orientation = $('#punto_' + id).data('orientation');

			    mySVG.drawLine({
			    left_node:'#punto_' + id,
			    right_node:'#contenedor_' + id,
			    horizantal_gap:0,
			    error:true,
			    width:1,
			    orientation: orientation
			  });
			});


			// Este código es para añadir las segundas líneas alineadas para el reporte,
			// debido a que al momento de crear el canvas para el pdf, se hace un "Re-Size",
			// esto cambia las medidas de la pantalla y las líneas ya no quedan de acuerdo a
			// donde deberían ir.
			var mySVG2 = $('#prueba5').connect2();

			$('.campo_texto').each(function() {
			  var id_conjunto = $(this).attr('id');
			  var id_sep = id_conjunto.split('_');
			  var id = id_sep[1];
			  var orientation = $('#punto_' + id).data('orientation');

			    mySVG2.drawLine({
			    left_node:'#punto_' + id,
			    right_node:'#contenedor_' + id,
			    horizantal_gap:0,
			    error:true,
			    width:1,
			    orientation: orientation
			  });
			});

			// Este segundo canvas estará oculto hasta que se presione el botón de descargar reporte
			canvas2 = document.getElementById("canvas2");
    	canvas2.style.display = "none";

		} else {
			setTimeout(function () {
				console.log('BANDERAAA: '+bandera_PDF);
				lines();
			}, 1000);
		}

	}


	// GENERAR PDF
	$("#generar-pdf").click(function(event){
			// Inicializamos el msj
			document.getElementById("msj").style.visibility = "hidden";
			document.getElementById("msj").innerHTML = '';
			// Mostramos mensaje de que está cargando el pdf
			if (mobile) {
				$('#generar-pdf').html('<i aria-hidden="true" class="fa fa-spinner fa-spin"></i>');
			} else {
				$('#generar-pdf').html('<i aria-hidden="true" class="fa fa-spinner fa-spin"></i> Descargando, espere por favor');
			}

			(async() => {
				try {
					const response = await generarPDF();

					// CUANDO NO HAY ERRORES
					// HREF no se puede deshabilitar, cambiaré el id para que no haga nada en el click
					$("#generar-pdf2").attr("id", "generar-pdf");
					canvas1 = document.getElementById("canvas1");
					canvas1.style.display = "block";

					canvas2 = document.getElementById("canvas2");
					canvas2.style.display = "none";

					document.getElementById("msj").style.visibility = "visible";
					document.getElementById("msj").style.color = "green";
					document.getElementById("msj").innerHTML = 'Descarga exitosa';

					if (mobile) {
						$('#generar-pdf').html('<i class="fa fa-file-pdf-o mr-1"></i>');
					} else {
						$('#generar-pdf').html('<i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte');
					}
				} catch (e) {
					// HREF no se puede deshabilitar, cambiaré el id para que no haga nada en el click
					$("#generar-pdf2").attr("id", "generar-pdf");
					canvas1 = document.getElementById("canvas1");
					canvas1.style.display = "block";

					canvas2 = document.getElementById("canvas2");
					canvas2.style.display = "none";

					document.getElementById("msj").style.visibility = "visible";
					document.getElementById("msj").style.color = "red";
					document.getElementById("msj").innerHTML = 'Error en la descarga';

					if (mobile) {
						$('#generar-pdf').html('<i class="fa fa-file-pdf-o mr-1"></i>');
					} else {
						$('#generar-pdf').html('<i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte');
					}
				}
			})()

			// HREF no se puede deshabilitar, cambiaré el id para que no haga nada en el click
			$("#generar-pdf").attr("id", "generar-pdf2");

		});

		function generarPDF(){
			return new Promise(async(resolve, reject) => {
				try {
					canvas1 = document.getElementById("canvas1");
					canvas1.style.display = "none";

					canvas2 = document.getElementById("canvas2");
					canvas2.style.display = "block";

					var element = new Array();

					element.push(document.getElementById('prueba1'));
					element.push(document.getElementById('prueba2'));
					element.push(document.getElementById('prueba3'));
					element.push(document.getElementById('prueba4'));
					element.push(document.getElementById('prueba5'));
					element.push(document.getElementById('prueba6'));
					element.push(document.getElementById('prueba7'));
					element.push(document.getElementById('prueba8'));
					element.push(document.getElementById('prueba9'));
					element.push(document.getElementById('prueba10'));
					element.push(document.getElementById('prueba11'));
					element.push(document.getElementById('prueba12'));
					element.push(document.getElementById('prueba13'));

					// element += document.getElementById('prueba3');
					$('meta')[2].setAttribute('content', 'width='+$(window).width());
					var opt = {
						filename:     'Reporte general total personal.pdf',
						image:        { type: 'jpeg', quality: 0.99 },
						// html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
						html2canvas:  { scale: 1, windowWidth: 1366 },
						jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
					};

					let doc = html2pdf().set(opt).from(element[0]).toPdf()
					for (let i = 0; i < 12; i++) {
						doc = doc.get('pdf').then(
							pdf => { pdf.addPage() }
						).from(element[i+1]).toContainer().toCanvas().toPdf()
					}

					await doc.save();
					$('meta')[2].setAttribute('content', 'width=device-width, initial-scale=1.0');
				} catch (e) {
					reject(0);
				}

				resolve(1);
			});
		}
});
