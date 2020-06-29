$(document).ready(function() {

	$('.single-select').select2();
	
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
	$('.js-switch').each(function() {
		new Switchery($(this)[0], $(this).data());
	});

	$('#modificar_password').change(function () {
   		if($(this).is(':checked')){
			$('#input_password').val('');
			$('#input_password').prop("disabled", false);
		}else{
			$('#input_password').val('******');
			$('#input_password').prop("disabled", true);
		}
	});
});