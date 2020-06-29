export function setHeader(info){
  console.log(info);
  return;

  $('head title').append('Resultados');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Resultados</h4>
							<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/diagnostico/instrucciones">Diagnóstico empresarial</a></li>
									<li class="breadcrumb-item active">Resultados</li>
							</ol>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-left group_h">
										<a href="/diagnostico/editar?id=23" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-pencil"></i>
										</a>
										<a href="/diagnostico/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group"></i>
										</a>
										<a href="/diagnostico/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/diagnostico/editar?id=23" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-pencil mr-1"></i>Editar Diagnóstico
										</a>
										<a href="/diagnostico/general" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-group mr-1"></i>Resultados generales
										</a>
										<a href="/diagnostico/reporte" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
}
