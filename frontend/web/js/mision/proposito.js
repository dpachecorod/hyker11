$(document).ready(function() {

	// Crea el encabezado anteriormente manejado con Breadcrumbs, añade título y los botones de la derecha
	$('head title').append('Propósito central');
	let mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
	let tags = `
			<div class="row">
					<div class="col-sm-5">
							<h4 class="page-title">Propósito central</h4>
					</div>
					<div class="col-sm-7">`;

	if (mobile) {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/mision/reporte-proposito" class="btn btn-success waves-effect waves-light btn_h1">
											<i class="fa fa-bar-chart mr-1"></i>
										</a>
								</div>
						</div>
				</div>`;
	} else {
		tags += `		<div class="btn-group float-sm-right group_h">
										<a href="/mision/reporte-proposito" class="btn btn-success waves-effect waves-light btn_h">
											<i class="fa fa-bar-chart mr-1"></i>Ver reporte
										</a>
								</div>
						</div>
				</div>`;
	}

	$('.main_row').before(tags);
	// Aquí termina el código para sustituir breadcrumbs



	var mySVG = $('body').connect();

	/*$('#btn_proposito').click(function() {
		mySVG.redrawLines();
	});

	$('.nav-tabs').find('a').on('shown.bs.tab', function () {
	    mySVG.redrawLines();
	});*/

	let bandera_proposito = 7;
	$('.campo_texto').each(function() {
		var id_conjunto = $(this).attr('id');
		var id_sep = id_conjunto.split('_');
		var id = id_sep[1];

		if($(this).val() == '') {
			bandera_proposito = id;
		}
	});

	$('.campo_texto').each(function() {
			var id_conjunto = $(this).attr('id');
			// console.log(id_conjunto);
			var id_sep = id_conjunto.split('_');
			var id = id_sep[1];
			var orientation = $('#punto_' + id).data('orientation');

  		if($(this).val() != '' && $(this).val() != 'Tu proposito central es: '){
		  		if(id < bandera_proposito) {
						$('#contenedor_' + id).removeClass('d-none');
			  		mySVG.drawLine({
							left_node:'#punto_' + id,
							right_node:'#contenedor_' + id,
							horizantal_gap:0,
							error:true,
							width:1,
							orientation: orientation
						});
					}
  		}
	});

	$('.campo_texto').bind('keyup change', function(e) {
		var total_vacios = 0;
    $('.campo_texto').each(function() {
	    if($(this).val() == ''){
	    	total_vacios++;
	    }
		});
		if($(this).val() == ''){
			var id_afectado = $(this).attr('id');
			console.log(id_afectado + 'id_afectado');
			var id_afectado_sep = id_afectado.split('_');
			for (var i = parseInt(id_afectado_sep[1]) + 1; i <= 6; i++) {
				console.log('Quitar:'+i);
				if(!$('#contenedor_' + i).hasClass('d-none')){
					mySVG.removeLine(i);
					var side = $('#punto_' + i).data('side');
	  				$('#contenedor_' + i).removeClass('animated', 'slideIn' + side);
					animateCSS('#contenedor_' + i, 'slideOut' + side, function(id_dui) {
						var side_2 = $('#punto_' + id_dui).data('side');
					  	$('#contenedor_' + id_dui).removeClass('animated', 'slideOut' + side_2);
						$('#contenedor_' + id_dui).addClass('d-none');
						mySVG.redrawLines();
					});
				}
			}
		}
		if(total_vacios > 1){
			$('#contenedor_6').css('visibility', 'hidden');
		}else{
			$('#contenedor_6').css('visibility', 'visible');
		}
	});

	$('.punto_btn').click(function() {
  		var id_conjunto = $(this).attr('id');
  		var id_sep = id_conjunto.split('_');
  		var id = id_sep[1];
  		var orientation = $(this).data('orientation');
  		var side = $(this).data('side');
  		if(id > 1){
  			var vacios = 0;
  			for (var i = id - 1; i >= 1; i--) {
  				if($('#campo_' + i).val() == '')
  					vacios++;
  			}
  			if(vacios == 0){
	  			if($('#contenedor_' + id).hasClass('d-none')){
	  				$('#contenedor_' + id).removeClass('d-none');
					animateCSS('#contenedor_' + id, 'slideIn' + side, function(id_dui) {
					  	mySVG.drawLine({
							left_node:'#punto_' + id_dui,
							right_node:'#contenedor_' + id_dui,
							horizantal_gap:0,
							error:true,
							width:1,
							orientation: orientation
						});
						mySVG.redrawLines();
					});
	  			}else{
	  				mySVG.removeLine(id);
	  				$('#contenedor_' + id).removeClass('animated', 'slideIn' + side);
					animateCSS('#contenedor_' + id, 'slideOut' + side, function(id_dui) {
					  	$('#contenedor_' + id_dui).removeClass('animated', 'slideOut' + side);
						$('#contenedor_' + id_dui).addClass('d-none');
						mySVG.redrawLines();
					});
	  			}
	  		}else{
	  			Lobibox.notify('error', {
				    pauseDelayOnHover: true,
				    size: 'mini',
				    rounded: true,
				    delayIndicator: false,
				    icon: 'fa fa-exclamation-circle',
		            continueDelayOnInactiveTab: false,
				    position: 'top right',
				    msg: 'Contesta las preguntas anteriores.'
			    });
	  		}
  		}else{
  			if($('#contenedor_' + id).hasClass('d-none')){
  				$('#contenedor_' + id).removeClass('d-none');
				animateCSS('#contenedor_' + id, 'slideIn' + side, function(id_dui) {
				  	mySVG.drawLine({
						left_node:'#punto_' + id_dui,
						right_node:'#contenedor_' + id_dui,
						horizantal_gap:0,
						error:true,
						width:1,
						orientation: orientation
					});
					mySVG.redrawLines();
				});
  			}else{
  				mySVG.removeLine(id);
  				$('#contenedor_' + id).removeClass('animated', 'slideIn' + side);
				animateCSS('#contenedor_' + id, 'slideOut' + side, function(id_dui) {
				  	$('#contenedor_' + id_dui).removeClass('animated', 'slideOut' + side);
					$('#contenedor_' + id_dui).addClass('d-none');
					mySVG.redrawLines();
				});
  			}
  		}
	});

	function animateCSS(element, animationName, callback) {
		var element_sep = element.split('_');
	    const node = document.querySelector(element)
	    node.classList.add('animated', animationName)

	    function handleAnimationEnd() {
	        node.classList.remove('animated', animationName)
	        node.removeEventListener('animationend', handleAnimationEnd)

	        if (typeof callback === 'function') callback(element_sep[1])
	    }

	    node.addEventListener('animationend', handleAnimationEnd)
	}
});
