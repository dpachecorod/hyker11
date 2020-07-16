$(document).ready(function() {
	// Gets the video src from the data-src on each button
	var $imageSrcClaro;  
	$('.img_logo_claro').click(function() {
	    $imageSrcClaro = $(this).data('bigimage');
	});
	console.log($imageSrcClaro);

	var $imageSrcOscuro;  
	$('.img_logo_oscuro').click(function() {
	    $imageSrcOscuro = $(this).data('bigimage');
	});
	console.log($imageSrcOscuro);
	  
	// when the modal is opened autoplay it  
	$('#myModalClaro').on('shown.bs.modal', function (e) {
		    
		// set the video src to autoplay and not to show related video. Youtube related video is like a box of chocolates... you never know what you're gonna get
		$("#image_claro").attr('src', $imageSrcClaro  ); 
	});
	  
	// reset the modal image
	$('#myModalClaro').on('hide.bs.modal', function (e) {
	    // a poor man's stop video
	    $("#image_claro").attr('src',''); 
	});

	// when the modal is opened autoplay it  
	$('#myModalOscuro').on('shown.bs.modal', function (e) {
		    
		// set the video src to autoplay and not to show related video. Youtube related video is like a box of chocolates... you never know what you're gonna get
		$("#image_oscuro").attr('src', $imageSrcOscuro  ); 
	});
	  
	// reset the modal image
	$('#myModalOscuro').on('hide.bs.modal', function (e) {
	    // a poor man's stop video
	    $("#image_oscuro").attr('src',''); 
	});
});

function prepararEliminarSlide(id, nombre){
	$('#contenedor_slide').html(nombre);
	var url = $('#btn_eliminar').attr('href').split("=");
	$('#btn_eliminar').attr('href', url[0]+'='+id);
	$('#modalConfirmarEliminar').modal('show');
}