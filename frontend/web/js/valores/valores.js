function myFunction(btn) {
	var total_valores_vacios = 0;
	var total_definiciones_vacios = 0;
	document.getElementById('lblV').innerHTML = '';
	document.getElementById('lblD').innerHTML = '';
	document.getElementById('lblV2').innerHTML = '';
	document.getElementById('lblD2').innerHTML = '';

console.log(btn.id);
	$('.campo_valor').each(function() {
			if($(this).val() == ''){
				total_valores_vacios++
				// console.log($(this).data('id'));
				if(btn.id == "btn_aplicar"){
						document.getElementById('lblV2').innerHTML += `<br> Valor ${$(this).data('id')}`;
				}else{
						document.getElementById('lblV').innerHTML += `<br> Valor ${$(this).data('id')}`;
				}
			}
	});

	$('.campo_definicion').each(function() {
			if($(this).val() == ''){
				total_definiciones_vacios++;
				if(btn.id == "btn_aplicar"){
						document.getElementById('lblD2').innerHTML += `<br> Valor ${$(this).data('id')}`;
				}else{
						document.getElementById('lblD').innerHTML += `<br> Valor ${$(this).data('id')}`;
				}
			}
	});

	if(total_valores_vacios == 0 && total_definiciones_vacios == 0){
		if(btn.id == "btn_aplicar"){
				window.location.href = '/valores/aplicar';
		}else{
				document.getElementById("valoresForm").submit();
		}
	}else{
		if(btn.id == "btn_continuar"){
			window.location.href = '/valores/aplicar';
		}else{
			if(btn.id == "btn_aplicar"){
				$("#valoresModal2").modal('show');
				if((total_valores_vacios + total_definiciones_vacios) > 1){
					document.getElementById('lblSB2').innerHTML = 'Los siguientes campos están vacíos, ¿desea continuar?';
				}else{
					document.getElementById('lblSB2').innerHTML = 'El siguiente campo está vacío, ¿desea continuar?';
				}
			}else{
				$("#valoresModal").modal('show');
				if((total_valores_vacios + total_definiciones_vacios) > 1){
					document.getElementById('lblSB').innerHTML = 'Los siguientes campos están vacíos, ¿desea continuar?';
				}else{
					document.getElementById('lblSB').innerHTML = 'El siguiente campo está vacío, ¿desea continuar?';
				}
			}
		}
	}
}

function sendData() {
	document.getElementById("valoresForm").submit();
}
//<button type="submit" id="btn_guardar_continuar" class="btn btn-success" name="guardar" <?= $total_valores_vacios == 0 && $total_definiciones_vacios == 0 ? '' : 'disabled' ?>>Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
