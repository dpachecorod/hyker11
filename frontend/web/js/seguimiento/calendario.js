$(document).ready( () => {
  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Seguimiento de Objetivos');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Seguimiento de Objetivos</h4>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/reporte" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-bar-chart"></i>
										</a>
                    <a href="/seguimiento/resumen-objetivos" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-area-chart"></i>
										</a>
                    <a href="/seguimiento/resumen-seguimiento" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-line-chart"></i>
										</a>`;
		if ($('#tipo_usuario').val() == '1') {
			tags += `			<a href="/seguimiento/asignacion" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-cogs"></i>
										</a>`;
		}
	  tags += `		</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/seguimiento/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Reporte Concentrado
										</a>
                    <a href="/seguimiento/resumen-objetivos" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-area-chart mr-1"></i>Resúmen Objetivos
										</a>
                    <a href="/seguimiento/resumen-seguimiento" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-line-chart mr-1"></i>Resúmen Iniciativas
										</a>`;
		if ($('#tipo_usuario').val() == '1') {
			tags += `			<a href="/seguimiento/asignacion" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-cogs mr-1"></i>Edita tu planeación
										</a>`;
		}
	  tags += `  </div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs
});
