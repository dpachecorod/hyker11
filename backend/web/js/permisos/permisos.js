$( document ).ready(function() {

  $('a.btn.btn-success').each(function(){
    if($(this).attr('data-accion') != null){
      $(this)[0].hidden = true;
    }
  });

// var nuevoBtn = $('a.btn.btn-success');
// jQuery.each( nuevoBtn, function( i, val ) {
//   val.hidden = true;
// });
// var opcBtn = $('button.btn.btn-primary');
// jQuery.each( opcBtn, function( i2, val2 ) {
//   val2.hidden = true;
// });
// var itemBtn = $('a.dropdowna-item');
// jQuery.each( itemBtn, function( i3, val3 ) {
//   val3.hidden = true;
// });
// var guardarBtn = $('button.btn.btn-success');
// jQuery.each( guardarBtn, function( i4, val4 ) {
//   val4.hidden = true;
// });

  $.ajax({
          data:  '2', //datos que se envian a traves de ajax
          url:   '../site/ajax', //archivo que recibe la peticion
          type:  'post', //método de envio
          success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve

                  var nuevoBtn = $('a.btn.btn-success');
                  var opcBtn = $('button.btn.btn-primary');
                  var itemBtn = $('a.dropdowna-item');
                  var guardarBtn = $('button.btn.btn-success');

                  $('a.btn.btn-success').each(function(){
                    let controlador = $(this)[0].baseURI.split('/')[4].toLowerCase();
                    let accion = $(this).attr('data-accion');
                    let hidden = $(this)[0];

                    jQuery.each( response.session, function( j, val2 ) {
                      // if(val2.accion == 'nuevo' ){ console.log(val2.controlador + " -  " + val2.accion);}
                        if(controlador == val2.controlador && accion == val2.accion){

                            hidden.hidden = false;
                        }
                    });
                  });
          }
  });

});
