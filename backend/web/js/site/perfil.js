$(document).ready(function() {

	var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
	$('.js-switch').each(function() {
		new Switchery($(this)[0], $(this).data());
	});

	// Gets the video src from the data-src on each button
	var $imageSrc;  
	$('.img_perfil').click(function() {
	    $imageSrc = $(this).data('bigimage');
	});
	console.log($imageSrc);
	  
	// when the modal is opened autoplay it  
	$('#myModal').on('shown.bs.modal', function (e) {
		    
		// set the video src to autoplay and not to show related video. Youtube related video is like a box of chocolates... you never know what you're gonna get
		$("#image").attr('src', $imageSrc  ); 
	});
	  
	// reset the modal image
	$('#myModal').on('hide.bs.modal', function (e) {
	    // a poor man's stop video
	    $("#image").attr('src',''); 
	});
   	// document ready

   	$('#modificar_password').change(function () {
   		if($(this).is(':checked')){
			$('#input_password').val('');
			$('#input_password').prop("disabled", false);
		}else{
			$('#input_password').val('******');
			$('#input_password').prop("disabled", true);
		}
	});

   	var id_usuario = $('#id_usuario').val();

    $('#btn_abrir_input_foto').click(function(){
		$('#input_foto_usuario').click();
	});

	$("#input_foto_usuario").change(function() {
		var file = this.files[0];
		var imagefile = file.type;
		var match= ["image/jpeg","image/png","image/jpg"];
		if(!((imagefile==match[0]) || (imagefile==match[1]) || (imagefile==match[2]))){
			return false;
		}else{
			var reader = new FileReader();
			reader.onload = logoIsLoaded;
			reader.readAsDataURL(this.files[0]);
		}
	});

	function logoIsLoaded(e) {
		var formData = new FormData();
		formData.append('id_usuario', id_usuario);
		var foto = document.getElementById('input_foto_usuario');
		var file = foto.files[0];
        var filename = $(foto).attr("data-filename");
        var name = 'foto_usuario';
        formData.append(name, file, filename);

        $.ajax({
			url: "guardar-foto-usuario",
			data: formData,
			contentType: false,
			cache: false,
			processData:false,
			type: "POST",
			dataType: "json",
			success: function(respuesta){
				console.log(respuesta);
				if(respuesta.respuesta_foto){
					$('#img_preview_foto').attr('src', e.target.result);
					$('#img_preview_foto').attr('data-bigimage', e.target.result);
					$('#img_perfil_header').attr('src', e.target.result);
					$('#img_perfil_header_2').attr('src', e.target.result);
					$('#img_perfil_sidebar').attr('src', e.target.result);
					swal("¡Guardado exitóso!", "Imagen actualizada correctamente.", "success");
				}else{
					swal("¡Guardado erroneo!", "Ocurrio un error al intentar guardar la imagen.", "error");
				}
			},
			error:function(){
				swal("¡Guardado erroneo!", "Ocurrio un error al intentar guardar la imagen.", "error");
			}
		});
	};
});