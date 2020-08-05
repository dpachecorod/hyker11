$(document).ready( () => {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Reporte');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Reporte</h4>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/seguimiento/calendario">Seguimiento</a></li>
                  <li class="breadcrumb-item active">Reporte</li>
              </ol>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-file-pdf-o"></i>
                    </a>

                    <a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-calendar"></i>
                    </a>
                </div>
            </div>
        </div>`;
  } else {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-file-pdf-o mr-1"></i>Descargar reporte
                    </a>

                    <a href="/seguimiento/calendario" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-calendar mr-1"></i>Regresa a tu planeación
                    </a>
                </div>
            </div>
        </div>`;
  }

  $('.main_row').before(tags);
  // Aquí termina el código para sustituir breadcrumbs



  $('#grafica_grave').easyPieChart({
    easing: 'easeOutBounce',
    barColor : 'rgba(235, 80, 118)',
    lineWidth: 10,
    trackColor : 'rgba(87, 87, 87)',
    scaleColor: false,
    onStep: function(from, to, percent) {
      $(this.el).find('.w_percent').text(Math.round(percent));
    }
  });

  $('#grafica_normal').easyPieChart({
    easing: 'easeOutBounce',
    barColor : 'rgba(251, 165, 64)',
    lineWidth: 10,
    trackColor : 'rgba(87, 87, 87)',
    scaleColor: false,
    onStep: function(from, to, percent) {
      $(this.el).find('.w_percent').text(Math.round(percent));
    }
  });

  $('#grafica_excelente').easyPieChart({
    easing: 'easeOutBounce',
    barColor : 'rgba(2, 186, 90)',
    lineWidth: 10,
    trackColor : 'rgba(87, 87, 87)',
    scaleColor: false,
    onStep: function(from, to, percent) {
      $(this.el).find('.w_percent').text(Math.round(percent));
    }
  });

  let total_height = 0;

  var src_img_logo = $('#primer_logo').attr('src');
  var src_img_logo_2 = $('#segundo_logo').attr('src');

  total_height += $('#contador_encabezados_objetivos').outerHeight(true) + 20;

  var contador_encabezados = 1;
  $('.fila_reporte_objetivos').each(function(){
    console.log(total_height);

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
    console.log(total_height);
  });

  total_height = $('#contador_encabezados_iniciativas').outerHeight(true) + 20;

  $('.fila_reporte_iniciativas').each(function(){
    console.log(total_height);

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
    console.log(total_height);
  });

   total_height = $('#contador_encabezados_resultados').outerHeight(true) + 20;

  $('.fila_reporte_resultados').each(function(){
    console.log(total_height);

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
    console.log(total_height);
  });


  $("#generar-pdf").click(function(event){

    var element = document.getElementById('prueba2');
    var opt = {
      filename:     'Reporte Seguimiento de Objetivos',
      image:        { type: 'jpeg', quality: 0.99 },
      html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
    };
    html2pdf(element, opt);

  });

});
