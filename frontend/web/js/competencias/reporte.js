$(document).ready( () => {

  // Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
  $('head title').append('Reporte');
  let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
  let tags = `
      <div class="row">
          <div class="col-sm-5">
              <h4 class="page-title">Reporte</h4>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/competencias/instrucciones">Competencias centrales</a></li>
                  <li class="breadcrumb-item active">Reporte</li>
              </ol>
          </div>
          <div class="col-sm-7">`;

  if (mobile) {
    tags += `		<div class="btn-group float-sm-right group_h">
                    <a href="javascript:void(0)" id="generar-pdf" class="btn btn-success waves-effect waves-light btn_h1">
                      <i class="fa fa-file-pdf-o"></i>
                    </a>

                    <a href="/competencias/resumen" class="btn btn-success waves-effect waves-light btn_h">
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

                    <a href="/competencias/resumen" class="btn btn-success waves-effect waves-light btn_h">
                      <i class="fa fa-user mr-1"></i>Resumen
                    </a>
                </div>
            </div>
        </div>`;
  }

  $('.main_row').before(tags);
  // Aquí termina el código para sustituir breadcrumbs



  $.ajax({
    url: 'obtener-datos-graficas',
    type: 'POST',
      data: {

    },
    success: function(data){

      var datos = [];
      var y_keys = [];
      var y_labels = [];
      var y_colors = [];

      for (var i = 0; i < data.valores.length; i++) {
        y_keys.push(data.valores[i]['key']);
        y_labels.push(data.valores[i]['label']);
        y_colors.push(data.valores[i]['color']);
      }

      for (var i = 0; i < data.competencias.length; i++) {
        var arr_datos = {nombre: data.competencias[i]['nombre'], empresa: data.competencias[i]['empresa']};
        for (var j = 0; j < data.competencias[i]['total_com']; j++) {
          arr_datos['com_'+j] = data.competencias[i]['com_'+j];
        }
        datos.push(arr_datos);
      }

      var chart = Morris.Area({
        element: 'line-chart',
        behaveLikeLine: true,
          ymax: 5,
            ymin: 0,
          gridIntegers: true,
          yLabelFormat: function(y){return y != Math.round(y)? Math.round(y) :y;},
        parseTime: false,
        data: datos,
        xkey: 'nombre',
        ykeys: y_keys,
        labels: y_labels,
        lineColors: y_colors,
        resize: true,
        gridTextColor : "#000",
        fillOpacity: 0.1,
        hideHover: 'always'
      });

      chart.options.labels.forEach(function(label, i){
          var legendlabel = $('<div class="col"><i class="fa fa-circle mr-2" style="color: '+ chart.options.lineColors[i] +'"></i> '+ label +'</div>');
          $('#legend').append(legendlabel);
      })
    },
    complete: function(data){
      let total_height = 0;

      var src_img_logo = $('#primer_logo').attr('src');
      var src_img_logo_2 = $('#segundo_logo').attr('src');

      total_height += $('table').outerHeight(true) + 20;

      var contador_encabezados = 1;
      $('.fila_reporte').each(function(){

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
      });
    }
  });

  $("#generar-pdf").click(function(event){

    var element = document.getElementById('prueba2');
    var opt = {
      filename:     'Reporte Competencias Centrales',
      image:        { type: 'jpeg', quality: 0.99 },
      html2canvas:  { scale: 1, dpi: 192, letterRendering: true},
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'p' }
    };
    html2pdf(element, opt);

  });
});
