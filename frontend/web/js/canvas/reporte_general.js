$(document).ready( () => {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Reporte general');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Reporte general</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/canvas/instrucciones">Canvas</a></li>
									<li class="breadcrumb-item active">Reporte general</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-file-pdf-o"></i>
										</a>

                    <a href="/canvas/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte
										</a>

                    <a href="/canvas/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Selecciona y ve los resultados de tu equipo
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



  let total_height = 0;

  var src_img_logo = $('#primer_logo').attr('src');
  var src_img_logo_2 = $('#segundo_logo').attr('src');

  total_height += $('table').outerHeight(true);

  $('.col-sm-12').each( (key, value) => {
    total_height += $('#c'+(key + 1)).outerHeight(true);

    if (total_height >= 1010 && key != 0) {
      $('#c'+(key + 1)).prepend(`<div class="html2pdf__page-break"></div><br>
                                  <table>
                                    <tr>
                                      <td class="title text-left"><img src="`+src_img_logo+`" style="width:100%; max-width:100px;"></td>
                                      <td class="title text-right"><img src="`+src_img_logo_2+`" style="width:100%; max-width:100px;"></td>
                                    </tr>
                                  </table><br>`);
      total_height = $('#c'+(key + 1)).outerHeight(true);
    }
  });


  $("#generar-pdf").click(function(event){

    var element = document.getElementById('prueba2');
		var opt = {
		  filename:     'Reporte General Canvas',
		  image:        { type: 'jpeg', quality: 0.99 },
		  html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
		  jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
		};
		html2pdf(element, opt);

	});
});
