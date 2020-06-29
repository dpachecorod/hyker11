$(document).ready( () => {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Reporte general');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Reporte general</h4>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/foda/instrucciones">FODA</a></li>
                  <li class="breadcrumb-item active">Reporte general</li>
              </ol>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-file-pdf-o"></i>
                    </a>

                    <a href="/analisis/panel" class="btn btn-success waves-effect waves-light btn_h">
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

                    <a href="/foda/general" class="btn btn-success waves-effect waves-light btn_h">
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

  var contador_secciones = [0, 0, 0, 0];

  var contador_actual = 0;

  $('.fila_respuesta').each(function(){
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
      total_height += $('#encabezado_cabezales_'+contador_actual).outerHeight(true);
    }

    total_height += $(this).outerHeight(true);

    if (total_height >= 950) {
      $(this).before(`<div class="html2pdf__page-break"></div><br>
                                  <table>
                                    <tr>
                                      <td class="title text-left"><img src="`+src_img_logo+`" style="width:100%; max-width:100px;"></td>
                                      <td class="title text-right"><img src="`+src_img_logo_2+`" style="width:100%; max-width:100px;"></td>
                                    </tr>
                                  </table><br>`);
      total_height = $(this).outerHeight(true);
    }
  });


  $("#generar-pdf").click(function(event){

    var element = document.getElementById('prueba2');
    var opt = {
      filename:     'Reporte general FODA',
      image:        { type: 'jpeg', quality: 0.99 },
      html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
      // html2canvas:  { backgroundColor: '#ffffff', scale: 1, windowWidth: 1366 },
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
    };
    html2pdf(element, opt);

  });
});
