$(document).ready( () => {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Reporte');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Reporte</h4>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/analisis/instrucciones">Análisis del entorno</a></li>
                  <li class="breadcrumb-item active">Reporte</li>
              </ol>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-file-pdf-o"></i>
                    </a>

                    <a href="/analisis/panel" class="btn btn-success waves-effect waves-light btn_h">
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

                    <a href="/analisis/panel" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-user mr-1"></i>Respuestas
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

  total_height += $('table').outerHeight(true) + 20;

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
    console.log(total_height);
  });


  $("#generar-pdf").click(function(event){

    var element = document.getElementById('prueba2');
    var opt = {
      filename:     'Reporte Análisis del Entorno',
      image:        { type: 'jpeg', quality: 0.99 },
      html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
    };
    html2pdf(element, opt);

  });
});
