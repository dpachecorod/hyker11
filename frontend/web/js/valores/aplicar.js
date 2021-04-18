function myFunction() {
  var total_valores_vacios = 0;

  $('.campo_valor').each(function() {
			if($(this).val() == ''){
				total_valores_vacios++
			}
	});

  if(total_valores_vacios != 0 ){
    $("#valoresModal").modal('show');
    document.getElementById('lblSB').innerHTML = 'Aún no ha completado todos los campos, ¿desea continuar?';
  } else {
      document.getElementById("aplicarForm").submit();
  }
}

function sendData() {
	document.getElementById("aplicarForm").submit();
}
