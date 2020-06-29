$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Reporte');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Reporte</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/diagnostico/instrucciones">Diagnóstico empresarial</a></li>
									<li class="breadcrumb-item active">Reporte</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-file-pdf-o"></i>
										</a> `;
		if ($('#diag2').val()) {
			tags += `			<a href="/diagnostico/resultado?id=${ $('#diag2').val() }" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-user"></i>
										</a>`;
		}
	  tags += `		</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte
										</a>`;
		if ($('#diag2').val()) {
			tags += `			<a href="/diagnostico/resultado?id=${ $('#diag2').val() }" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-user mr-1"></i>Resultados
										</a>`;
		}
	  tags += `		</div>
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
			// Los ultimos 2 grupos sobrepasan el alto total del canvas, por lo que los corto
			// y pego en otro div, así no perderán propiedades al momento de descargar el PDF
				// let groups = $('.cuest_group');
				// $('.ib2').append(groups[5]);
				// $('.ib2').append(groups[6]);

	      let total_height = 0;

	      var src_img_logo = $('#primer_logo').attr('src');
	      var src_img_logo_2 = $('#segundo_logo').attr('src');

	      total_height += $('table').outerHeight(true) + 20;

	      var contador_encabezados = 1;
	      $('.fila_reporte').each(function(){

	        total_height += $(this).outerHeight(true);

	        $(this).attr('data-dui', total_height);

	        if (total_height >= 1000) {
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

				// $('.html2pdf__page-break')[9].remove();
	    }
	});


	// let groups = $('.cuest_group');
	// let aux = groups;
	// let aux_tag = new_tag;


	$("#generar-pdf").click(function(event){

  		var element = document.getElementById('prueba2');
			var element2 = document.getElementById('prueba3');
		var opt = {
		  filename:     'Reporte Diagnostico',
		  image:        { type: 'jpeg', quality: 0.99 },
		  // html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
			html2canvas:  { backgroundColor: '#ffffff', scale: 1, windowWidth: 1366 },
		  jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
		};

		// Puts the first element into the PDF, goes to a new page, and puts a second element on.
		// html2pdf().from(element).toPdf().get('pdf').then(function (pdf) {
		//     pdf.addPage();
		// }).from(element2).toContainer().toCanvas().toPdf().save();
		// html2pdf().from(element).save();
		html2pdf(element, opt);
	});
});
