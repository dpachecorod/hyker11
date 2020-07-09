$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Reporte general propósito');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Reporte general propósito</h4>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-file-pdf-o"></i>
                    </a>

                    <a href="/mision/proposito" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-user"></i>
                    </a>
                </div>
            </div>
        </div>`;
  } else {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte
                    </a>

                    <a href="/mision/proposito" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-user mr-1"></i>Propósito
                    </a>
                </div>
            </div>
        </div>`;
  }

  $('.main_row').before(tags);
  // Aquí termina el código para sustituir breadcrumbs




	var mySVG = $('#prueba2').connect();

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

	var moya = $('#prueba2');
	var arturo = moya.clone();
	arturo.attr('id', 'prueba3');
	$('#reporte').append(arturo);
	$('.col-lg-6')[2].setAttribute('style', 'width: 50%; padding-left: 12.5px; padding-right: 12.5px');
	$('.col-lg-6')[3].setAttribute('style', 'width: 50%; padding-left: 12.5px; padding-right: 12.5px');
	$('.col-lg-6')[2].setAttribute('class', '');
	$('.col-lg-6')[2].setAttribute('class', '');

	$('#prueba3').attr('style', 'display: none');

	var mySVG2 = $('body').connect3();

	$('.campo_texto').each(function() {
		var id_conjunto = $(this).attr('id');
		var id_sep = id_conjunto.split('_');
		var id = id_sep[1];
		var orientation = $('#punto_' + id).data('orientation');

		if ($('#prueba3')) {
			mySVG2.drawLine({
				left_node:'#punto_' + id,
				right_node:'#contenedor_' + id,
				horizantal_gap:0,
				error:true,
				width:1,
				orientation: orientation
			});
		} else {
			console.log('NOSTA');
		}
	});

  	$("#generar-pdf").click(function(event){

  		$('#prueba3').attr('style', 'display: block');
	    $('meta')[2].setAttribute('content', 'width='+$(window).width());

	    var element = document.getElementById('prueba3');
	    var opt = {
	      filename:     'Reporte General Propósito',
	      image:        { type: 'jpeg', quality: 0.99 },
	      html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
	      jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
	    };
	    html2pdf(element, opt);

	    $('meta')[2].setAttribute('content', 'width=device-width, initial-scale=1.0');
    	setTimeout( () => {
      		$('#prueba3').attr('style', 'display: none');
		}, 2000);

  	});

});
