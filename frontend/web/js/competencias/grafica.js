$(document).ready(function() {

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

			console.log(datos);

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
			});

			chart.options.labels.forEach(function(label, i){
			    var legendlabel = $('<div class="col"><i class="fa fa-circle mr-2" style="color: '+ chart.options.lineColors[i] +'"></i> '+ label +'</div>');
			    $('#legend').append(legendlabel);
			})
		}
	});
});