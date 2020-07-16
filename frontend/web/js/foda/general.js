$(document).ready(function() {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Resultados generales');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Resultados generales</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/foda/instrucciones">FODA</a></li>
									<li class="breadcrumb-item active">Resultados generales</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#seccion').val() == '1') {
			tags += `			<a href="/foda/panel" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-user"></i>
										</a>`;
		}

    if ($('#id_tipo_cliente').val() == '1') {
			tags += `			<a href="/foda/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart"></i>
										</a>`;
		}
	  tags += `  </div>
						</div>
				</div>`;

	} else {
		tags += `		<div class="btn-group float-sm-right group_h"> `;

		if ($('#seccion').val() == '1') {
			tags += `			<a href="/foda/panel" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-user mr-1"></i>Respuestas
										</a>`;
		}

    if ($('#id_tipo_cliente').val() == '1') {
			tags += `			<a href="/foda/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Reporte general
										</a>`;
		}
	  tags += `  </div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



    $('.btnNext').click(function(){
        $('.nav-tabs > .nav-item  > .active').parent().next('li').find('a').trigger('click');
    });

    $('.btnPrevious').click(function(){
        $('.nav-tabs > .nav-item  > .active').parent().prev('li').find('a').trigger('click');
    });
});
