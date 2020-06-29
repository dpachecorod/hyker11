$(document).ready( () => {
  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Resúmen');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Resúmen</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/competencias/instrucciones">Competencias centrales</a></li>
									<li class="breadcrumb-item active">Resúmen</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/competencias/grafica" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-area-chart"></i>
										</a>
	  								<a href="/competencias/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-user"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/competencias/grafica" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-area-chart mr-1"></i>Gráfica
										</a>
										<a href="/competencias/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs




});
