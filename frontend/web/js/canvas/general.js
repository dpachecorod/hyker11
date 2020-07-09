$(document).ready(function() {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Preguntas');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Preguntas</h4>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/diagnostico/instrucciones">Canvas</a></li>
                  <li class="breadcrumb-item active">Preguntas</li>
              </ol>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="/canvas/lienzo" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-user"></i>
                    </a> `;
    if ($('#id_tipo_cliente').val() == '1') {
      tags += `			<a href="/canvas/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-bar-chart"></i>
                    </a>`;
    }
    tags += `	  </div>
            </div>
        </div>`;
  } else {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="/canvas/lienzo" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-user mr-1"></i>Resúmen personal
                    </a>`;
    if ($('#id_tipo_cliente').val() == '1') {
      tags += `			<a href="/canvas/reporte-general" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-bar-chart mr-1"></i>Reporte general
                    </a>`;
    }
    tags += `		</div>
            </div>
        </div>`;
  }

  $('.main_row').before(tags);
  // Aquí termina el código para sustituir breadcrumbs


});
