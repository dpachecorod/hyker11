$(function () {
  var $padres = [];
  var funcionesH = JSON.parse($("#funcionesH").text());
  Object.keys(funcionesH).forEach(function (f1){
    $('#funcion_' + f1).change(function () {
        if($("#funcion_" + f1).prop('checked')){
          $padres = f1;
          activar(funcionesH[f1], $padres);
        }else{
          desactivar(funcionesH[f1]);
        }
    });

    Object.keys(funcionesH[f1]).forEach(function (f2){
      $('#funcion_' + f2).change(function () {
          if($("#funcion_" + f2).prop('checked')){
            $padres = [f1,f2];
            activar(funcionesH[f1][f2], $padres);
          }else{
            desactivar(funcionesH[f1][f2]);
          }
      });

      Object.keys(funcionesH[f1][f2]).forEach(function (f3){
        $('#funcion_' + f3).change(function () {
            if($("#funcion_" + f3).prop('checked')){
              $padres = [f1,f2,f3];
              activar(funcionesH[f1][f2][f3], $padres);
            }else{
              desactivar(funcionesH[f1][f2][f3]);
            }
        });

        Object.keys(funcionesH[f1][f2][f3]).forEach(function (f4){
          $('#funcion_' + f4).change(function () {
              if($("#funcion_" + f4).prop('checked')){
                $padres = [f1,f2,f3,f4];
                activar(funcionesH[f1][f2][f3][f4], $padres);
              }else{
                desactivar(funcionesH[f1][f2][f3][f4]);
              }
          });

          Object.keys(funcionesH[f1][f2][f3][f4]).forEach(function (f5){
            $('#funcion_' + f5).change(function () {
                if($("#funcion_" + f5).prop('checked')){
                  $padres = [f1,f2,f3,f4,f5];
                  activar(funcionesH[f1][f2][f3][f4][f5], $padres);
                }else{
                  desactivar(funcionesH[f1][f2][f3][f4][f5]);
                }
            });

            Object.keys(funcionesH[f1][f2][f3][f4][f5]).forEach(function (f6){
              $('#funcion_' + f6).change(function () {
                  if($("#funcion_" + f6).prop('checked')){
                    $padres = [f1,f2,f3,f4,f5,f6];
                    activar(funcionesH[f1][f2][f3][f4][f5][f6], $padres);
                  }else{
                    desactivar(funcionesH[f1][f2][f3][f4][f5][f6]);
                  }
              });

            });
          });
        });
      });
    });
  });
});


function activar(obj, padres){
  var o2 = JSON.stringify(obj);
  o2 += JSON.stringify(padres);
  var ej = o2.split('"');
  var o = ej.filter(function(v, i) {
    // check the index is odd
    return i % 2 != 0;
  });

  var array = JSON.parse("[" + o + "]");

  array.forEach(function(element) {
    $("#funcion_" + element).prop('checked', true);
  });


}

function desactivar(obj){
  var o2 = JSON.stringify(obj);
  var ej = o2.split('"');

  var o = ej.filter(function(v, i) {
    // check the index is odd
    return i % 2 != 0;
  });

  var array = JSON.parse("[" + o + "]");

  array.forEach(function(element) {
    $("#funcion_" + element).prop('checked', false);
  });
}
