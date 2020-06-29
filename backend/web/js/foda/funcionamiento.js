function prepararEditarConfiguracion(id, nombre){
	$.ajax({
        url: 'obtener-configuracion',
        type: 'POST',
        data: {
            id: id,
        },
        beforeSend: function(){
            $('#header_configuracion').html();
            $('#id_configuracion').val(id);
        },
        success: function (data) {

        	$('#min_f').val(data.configuracion['min_f']);
			$('#max_f').val(data.configuracion['max_f']);
			$('#min_d').val(data.configuracion['min_d']);
			$('#max_d').val(data.configuracion['max_d']);
        },
        complete: function(data){
        	$('#header_configuracion').html('Editar rango para ' + nombre);
            $('#modalEditarConfiguracion').modal('show');
        }
    });
}

function prepararEditarArea(id, nombre){
	$.ajax({
        url: 'obtener-area',
        type: 'POST',
        data: {
            id: id,
        },
        beforeSend: function(){
            $('#header_area').html();
            $('#id_area').val(id);
        },
        success: function (data) {

        	$('#icono').val(data.area['icono']);
            $('#color').val(data.area['color']);
            $('#explicacion_1').html(data.area['explicacion_1']);
			$('#explicacion_2').html(data.area['explicacion_2']);
        },
        complete: function(data){
        	$('#header_area').html('Editar ' + nombre);
            $('#modalEditarArea').modal('show');
        }
    });
	$('#modalEditarArea').modal('show');
}

function prepararEditarSector(id, nombre){
	$.ajax({
        url: 'obtener-sector',
        type: 'POST',
        data: {
            id: id,
        },
        beforeSend: function(){
            $('#header_sector').html();
            $('#id_sector').val(id);
        },
        success: function (data) {

        	$('#ingresos').val(data.sector['ingresos']);
			$('#trabajadores').val(data.sector['trabajadores']);
			$('#diagnostico').val(data.sector['diagnostico']);
			$('#mi_min').val(data.sector['mi_min']);
			$('#mi_max').val(data.sector['mi_max']);
			$('#pe_min').val(data.sector['pe_min']);
			$('#pe_max').val(data.sector['pe_max']);
			$('#me_min').val(data.sector['me_min']);
			$('#me_max').val(data.sector['me_max']);
        },
        complete: function(data){
        	$('#header_sector').html('Editar sector ' + nombre);
            $('#modalEditarSector').modal('show');
        }
    });
	$('#modalEditarSector').modal('show');
}