function prepararEliminar(id, nombre){
	$('#contenedor_tipo_usuario').html(nombre);
	var url = $('#btn_eliminar').attr('href').split("=");
	$('#btn_eliminar').attr('href', url[0]+'='+id);
	$('#modalConfirmarEliminar').modal('show');
}