<?php
namespace common\components;

use Yii;
use yii\web\Controller;

use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use yii\data\ActiveDataProvider;

use common\models\Usuarios;
use common\models\Funciones;
use common\models\TiposUsuarios;
use common\models\Permisos;
use common\models\UsuariosClientes;

use yii\base\Exception;
/**
 * Site controller
 */
class Helpers
{
	
  public static function getfunctions($padre){
    //Obtenemos los datos del usuario para saber su "id_tipo_usuario"
    $usuario = \Yii::$app->user->getIdentity();

    //Obtenemos una lista de funciones padres
		$funciones = Funciones::find()->where('id_padre = 0 AND eliminado = 0')->select('id')->all();

    //Obtenemos lista de permisos que tiene el "tipo usuario" actual
		$permisos = Permisos::find()->where('id_tipo_usuario = '.$usuario->id_tipo_usuario.' AND eliminado = 0')->select(['id_funcion'])->all();

    //Pasamos el array de objetos a un array de enteros solamente
    $permisos_array = array();
    foreach ($permisos as $value) {
      array_push($permisos_array,$value['id_funcion']);
    }

    //A continuación se comparará la lista de funciones existentes con las funciones a las que tiene permitido
    //el usuario actual acceder, de esta forma haremos un array de arrays de funciones padres e hijos de las
    //funciones a las que tiene acceso el usuario. Se busca preguntar desde arriba hacia abajo si el usuario tiene
    //permiso, así solo vas comparando padres y ves si imprimes o no a los hijos.
		$fh = array();
		foreach ($funciones as $funcion) {

			if (in_array($funcion['id'], $permisos_array)) {
				$fh[$funcion->id] = array();
				$f2 = Funciones::find()->where('id_padre = '.$funcion['id'].' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
				foreach ($f2 as $ff2) {
					if (in_array($ff2['id'], $permisos_array)) {
						$fh[$funcion->id][$ff2->id] = array();
						$f3 = Funciones::find()->where('id_padre = '.$ff2->id.' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
						foreach ($f3 as $ff3) {
							if (in_array($ff3['id'], $permisos_array)) {
								$fh[$funcion->id][$ff2->id][$ff3->id] = array();
								$f4 = Funciones::find()->where('id_padre = '.$ff3->id.' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
								foreach ($f4 as $ff4) {
									if (in_array($ff4['id'], $permisos_array)) {
										$fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id] = array();
										$f5 = Funciones::find()->where('id_padre = '.$ff4->id.' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
										foreach ($f5 as $ff5) {
											if (in_array($ff5['id'], $permisos_array)) {
												$fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id] = array();
												$f6 = Funciones::find()->where('id_padre = '.$ff5->id.' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
												foreach ($f6 as $ff6) {
													if (in_array($ff6['id'], $permisos_array)) {
														$fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id][$ff6->id] = array();
														$f7 = Funciones::find()->where('id_padre = '.$ff6->id.' AND eliminado = 0 AND tipo = 1')->orderBy(['nombre' => SORT_ASC])->all();
														foreach ($f7 as $ff7) {
															if (in_array($ff7['id'], $permisos_array)) {
																$fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id][$ff6->id][$ff7->id] = $ff7->id;

															}
														}
													}
												}
											}
										}
									}
								}
							}
						}
					}
				}
			}
		}

		return $fh;

	}

}
