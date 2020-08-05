<?php

namespace backend\controllers;

use Yii;

use yii\db\Expression;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SlidesInicio;
use common\models\Nosotros;
use common\models\Servicios;
use common\models\Registrate;
use common\models\Sistemas;
use common\models\CaracteristicasSistemas;
use common\models\PaquetesSistemas;
use common\models\PaquetesCaracteristicas;
use common\models\Temas;
use common\models\WebHiker;

/**
 * PaginaController implements the CRUD actions for Pagina model.
 */

class PaginaController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['inicio', 'nuevo-inicio-slide', 'editar-inicio-slide', 'eliminar-inicio-slide', 'nosotros', 'servicios', 'nuevo-servicio', 'editar-servicio', 'eliminar-servicio', 'registrate', 'sistemas', 'nueva-caracteristica', 'editar-caracteristica', 'eliminar-caracteristica', 'nuevo-paquete', 'editar-paquete', 'eliminar-paquete', 'aprende', 'nuevo-tema', 'editar-tema', 'eliminar-tema'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actionInicio()
    {
        try {
          if (isset(Yii::$app->session['permisos'][110])) {
            $modeloSlides = SlidesInicio::find()->where('eliminado = 0')->orderBy(['orden' => SORT_ASC]);
            $slidesDataProvider = new ActiveDataProvider([
                'query' => $modeloSlides,
                'pagination' => false,
            ]);

            $imagenes_logo = new SlidesInicio();
            $web_hiker = WebHiker::findOne('1');

            if (isset(Yii::$app->session['permisos'][135])) {
              if(isset($_POST['guardar'])){
                  if(isset($_FILES['logo_claro']['type'])){
                      $validextensions = array('jpeg', 'jpg', 'png');
                      $temporary = explode('.', $_FILES['logo_claro']['name']);
                      $file_extension = end($temporary);
                      if (((strtolower($_FILES['logo_claro']['type']) == 'image/jpg') || (strtolower($_FILES['logo_claro']['type']) == 'image/jpeg') || (strtolower($_FILES['logo_claro']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                          if ($_FILES['logo_claro']['error'] > 0){
                              //error al cargar
                          }else{
                              if(file_exists($imagenes_logo->getUrlLogo('claro'))){
                                  $imagenes_logo->deleteImageLogo('claro');
                              }
                              $sourcePath = $_FILES['logo_claro']['tmp_name'];
                              $targetPath = $imagenes_logo->getPathLogo('claro');
                              if(move_uploaded_file($sourcePath,$targetPath)){
                                  //buena carga
                              }else{
                                  //error al guardar
                              }
                          }
                      }else{
                          //error al tipo de imagen
                      }
                  }

                  if(isset($_FILES['logo_oscuro']['type'])){
                      $validextensions = array('jpeg', 'jpg', 'png');
                      $temporary = explode('.', $_FILES['logo_oscuro']['name']);
                      $file_extension = end($temporary);
                      if (((strtolower($_FILES['logo_oscuro']['type']) == 'image/jpg') || (strtolower($_FILES['logo_oscuro']['type']) == 'image/jpeg') || (strtolower($_FILES['logo_oscuro']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                          if ($_FILES['logo_oscuro']['error'] > 0){
                              //error al cargar
                          }else{
                              if(file_exists($imagenes_logo->getUrlLogo('oscuro'))){
                                  $imagenes_logo->deleteImageLogo('oscuro');
                              }
                              $sourcePath = $_FILES['logo_oscuro']['tmp_name'];
                              $targetPath = $imagenes_logo->getPathLogo('oscuro');
                              if(move_uploaded_file($sourcePath,$targetPath)){
                                  //buena carga
                              }else{
                                  //error al guardar
                              }
                          }
                      }else{
                          //error al tipo de imagen
                      }
                  }

                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->save(false);
              }
            }


            return $this->render('inicio', [
                'web_hiker' => $web_hiker,
                'imagenes_logo' => $imagenes_logo,
                'slidesDataProvider' => $slidesDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevoInicioSlide()
    {
        try {
          if (isset(Yii::$app->session['permisos'][111])) {
            if(isset($_POST['guardar'])){

                SlidesInicio::updateAll(['orden' => new Expression('orden + 1')], 'orden >= '.$_POST['orden'].' AND eliminado = 0');

                $slide = new SlidesInicio();
                $slide->tipo_slide = $_POST['tipo_slide'];
                $slide->orden = $_POST['orden'];
                $slide->titulo = $_POST['titulo'];
                $slide->descripcion = $_POST['descripcion'];
                if($slide->save(false)){
                    if($_POST['tipo_slide']){
                        if(isset($_FILES['imagen']['type'])){
                            $validextensions = array('jpeg', 'jpg', 'png');
                            $temporary = explode('.', $_FILES['imagen']['name']);
                            $file_extension = end($temporary);
                            if (((strtolower($_FILES['imagen']['type']) == 'image/jpg') || (strtolower($_FILES['imagen']['type']) == 'image/jpeg') || (strtolower($_FILES['imagen']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                                if ($_FILES['imagen']['error'] > 0){
                                    //error al cargar
                                }else{
                                    if(file_exists($slide->getUrl())){
                                        $slide->deleteImage();
                                    }
                                    $sourcePath = $_FILES['imagen']['tmp_name'];
                                    $targetPath = $slide->getPath();
                                    if(move_uploaded_file($sourcePath,$targetPath)){
                                        //buena carga
                                    }else{
                                        //error al guardar
                                    }
                                }
                            }else{
                                //error al tipo de imagen
                            }
                        }
                    }else{
                        if(isset($_FILES['video']['type'])){
                            $validextensions = array('mp4');
                            $temporary = explode('.', $_FILES['video']['name']);
                            $file_extension = end($temporary);
                            if (((strtolower($_FILES['video']['type']) == 'video/mp4')) && in_array(strtolower($file_extension), $validextensions)) {
                                if ($_FILES['video']['error'] > 0){
                                    //error al cargar
                                }else{
                                    if(file_exists($slide->getUrlVideo())){
                                        $slide->deleteVideo();
                                    }
                                    $sourcePath = $_FILES['video']['tmp_name'];
                                    $targetPath = $slide->getPathVideo();
                                    if(move_uploaded_file($sourcePath,$targetPath)){
                                        //buena carga
                                    }else{
                                        //error al guardar
                                    }
                                }
                            }else{
                                //error al tipo de video
                            }
                        }
                    }
                }

                return $this->redirect(['pagina/inicio']);
            }

            $total_slides = SlidesInicio::find()->where('eliminado = 0')->count();

            return $this->render('nuevo_inicio_slide', [
                'total_slides' => $total_slides,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarInicioSlide($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][112])) {
            $slide = SlidesInicio::findOne($id);

            if(isset($_POST['guardar'])){

                if($_POST['orden'] < $slide->orden){
                    SlidesInicio::updateAll(['orden' => new Expression('orden + 1')], 'orden >= '.$_POST['orden'].' AND orden < '.$slide->orden.' AND eliminado = 0');
                }

                if($_POST['orden'] > $slide->orden){
                    SlidesInicio::updateAll(['orden' => new Expression('orden - 1')], 'orden <= '.$_POST['orden'].' AND orden > '.$slide->orden.' AND eliminado = 0');
                }

                $slide->tipo_slide = $_POST['tipo_slide'];
                $slide->orden = $_POST['orden'];
                $slide->titulo = $_POST['titulo'];
                $slide->descripcion = $_POST['descripcion'];
                if($slide->save(false)){

                    if($_POST['tipo_slide'] == '0'){
                        if(isset($_FILES['imagen']['type'])){
                            $validextensions = array('jpeg', 'jpg', 'png');
                            $temporary = explode('.', $_FILES['imagen']['name']);
                            $file_extension = end($temporary);
                            if (((strtolower($_FILES['imagen']['type']) == 'image/jpg') || (strtolower($_FILES['imagen']['type']) == 'image/jpeg') || (strtolower($_FILES['imagen']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                                if ($_FILES['imagen']['error'] > 0){
                                    //error al cargar
                                }else{
                                    if(file_exists($slide->getUrl())){
                                        $slide->deleteImage();
                                    }
                                    $sourcePath = $_FILES['imagen']['tmp_name'];
                                    $targetPath = $slide->getPath();
                                    if(move_uploaded_file($sourcePath,$targetPath)){
                                        //buena carga
                                    }else{
                                        //error al guardar
                                    }
                                }
                            }else{
                                //error al tipo de imagen
                            }
                        }
                    }else{
                        if(isset($_FILES['video']['type'])){
                            $validextensions = array('mp4');
                            $temporary = explode('.', $_FILES['video']['name']);
                            $file_extension = end($temporary);
                            if (((strtolower($_FILES['video']['type']) == 'video/mp4')) && in_array(strtolower($file_extension), $validextensions)) {
                                if ($_FILES['video']['error'] > 0){
                                    //error al cargar
                                }else{
                                    if(file_exists($slide->getUrlVideo())){
                                        $slide->deleteVideo();
                                    }
                                    $sourcePath = $_FILES['video']['tmp_name'];
                                    $targetPath = $slide->getPathVideo();
                                    if(move_uploaded_file($sourcePath,$targetPath)){
                                        //buena carga
                                    }else{
                                        //error al guardar
                                    }
                                }
                            }else{
                                //error al tipo de video
                            }
                        }
                    }
                }

                return $this->redirect(['pagina/inicio']);
            }

            $total_slides = SlidesInicio::find()->where('eliminado = 0')->count();

            return $this->render('editar_inicio_slide', [
                'slide' => $slide,
                'total_slides' => $total_slides,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminarInicioSlide($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][113])) {
            $slide = SlidesInicio::findOne($id);
            $slide->orden = 0;
            $slide->eliminado = 1;
            if($slide->save(false)){
                SlidesInicio::updateAll(['orden' => new Expression('orden - 1')], 'orden > '.$slide->orden.' AND eliminado = 0');

                if($slide->tipo_slide == '0')
                    $slide->deleteImage();
                else
                    $slide->deleteVideo();
            }

            return $this->redirect(['pagina/inicio']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNosotros()
    {
        try {
          if (isset(Yii::$app->session['permisos'][114])) {
            $nosotros = Nosotros::findOne('1');
            $web_hiker = WebHiker::findOne('2');

            if (isset(Yii::$app->session['permisos'][136])) {
              if(isset($_POST['guardar'])){
                  $nosotros->descripcion = $_POST['descripcion'];
                  $nosotros->puntos = $_POST['puntos'];
                  $nosotros->save(false);

                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->save(false);
              }
            }

            return $this->render('nosotros', [
                'web_hiker' => $web_hiker,
                'nosotros' => $nosotros,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionServicios()
    {
        try {
          if (isset(Yii::$app->session['permisos'][115])) {
            $modeloServicios = Servicios::find()->where('eliminado = 0');
            $serviciosDataProvider = new ActiveDataProvider([
                'query' => $modeloServicios,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            $web_hiker = WebHiker::findOne('3');

            if (isset(Yii::$app->session['permisos'][138])) {
              if(isset($_POST['guardar'])){
                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->descripcion = $_POST['descripcion'];
                  $web_hiker->save(false);
              }
            }

            return $this->render('servicios', [
                'web_hiker' => $web_hiker,
                'serviciosDataProvider' => $serviciosDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevoServicio()
    {
        try {
          if (isset(Yii::$app->session['permisos'][116])) {
            if(isset($_POST['guardar'])){
                $servicio = new Servicios();
                $servicio->nombre = $_POST['nombre'];
                $servicio->icono = $_POST['icono'];
                $servicio->previa = $_POST['previa'];
                $servicio->contenido = $_POST['contenido'];
                $servicio->save(false);

                return $this->redirect(['pagina/servicios']);
            }

            return $this->render('nuevo_servicio');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarServicio($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][117])) {
            $servicio = Servicios::findOne($id);

            if(isset($_POST['guardar'])){
                $servicio->nombre = $_POST['nombre'];
                $servicio->icono = $_POST['icono'];
                $servicio->previa = $_POST['previa'];
                $servicio->contenido = $_POST['contenido'];
                $servicio->save(false);

                return $this->redirect(['pagina/servicios']);
            }

            return $this->render('editar_servicio', [
                'servicio' => $servicio,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminarServicio($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][118])) {
            $servicio = Servicios::findOne($id);
            $servicio->eliminado = 1;
            $servicio->save(false);

            return $this->redirect(['pagina/servicios']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionRegistrate()
    {
        try {
          if (isset(Yii::$app->session['permisos'][119])) {
            $registrate = Registrate::findOne('1');
            $web_hiker = WebHiker::findOne('6');

            if (isset(Yii::$app->session['permisos'][137])) {
              if(isset($_POST['guardar'])){
                  $registrate->telefono = $_POST['telefono'];
                  $registrate->telefono_visible = $_POST['telefono_visible'];
                  $registrate->save(false);

                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->save(false);
              }
            }

            return $this->render('registrate', [
                'web_hiker' => $web_hiker,
                'registrate' => $registrate,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionSistemas()
    {
        try {
          if (isset(Yii::$app->session['permisos'][120])) {
            $sistemas = Sistemas::findOne('1');
            $web_hiker = WebHiker::findOne('4');

            if (isset(Yii::$app->session['permisos'][139])) {
              if(isset($_POST['guardar'])){
                  $sistemas->descripcion = $_POST['descripcion'];
                  $sistemas->save(false);

                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->save(false);
              }
            }

            $modeloCaracteristicas = CaracteristicasSistemas::find()->where('eliminado = 0');
            $caracteristicasDataProvider = new ActiveDataProvider([
                'query' => $modeloCaracteristicas,
                'pagination' => false,
            ]);

            $modeloPaquetes = PaquetesSistemas::find()->where('eliminado = 0');
            $paquetesDataProvider = new ActiveDataProvider([
                'query' => $modeloPaquetes,
                'pagination' => false,
            ]);

            return $this->render('sistemas', [
                'web_hiker' => $web_hiker,
                'sistemas' => $sistemas,
                'caracteristicasDataProvider' => $caracteristicasDataProvider,
                'paquetesDataProvider' => $paquetesDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevaCaracteristica()
    {
        try {
          if (isset(Yii::$app->session['permisos'][121])) {
            if(isset($_POST['guardar'])){
                $caracteristica = new CaracteristicasSistemas();
                $caracteristica->nombre = $_POST['nombre'];
                $caracteristica->save(false);

                return $this->redirect(['pagina/sistemas']);
            }

            return $this->render('nueva_caracteristica');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarCaracteristica($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][122])) {
            $caracteristica = CaracteristicasSistemas::findOne($id);

            if(isset($_POST['guardar'])){
                $caracteristica->nombre = $_POST['nombre'];
                $caracteristica->save(false);

                return $this->redirect(['pagina/sistemas']);
            }

            return $this->render('editar_caracteristica', [
                'caracteristica' => $caracteristica,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminarCaracteristica($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][123])) {
            $caracteristica = CaracteristicasSistemas::findOne($id);
            $caracteristica->eliminado = 1;
            $caracteristica->save(false);

            return $this->redirect(['pagina/sistemas']);

          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevoPaquete()
    {
        try {
          if (isset(Yii::$app->session['permisos'][124])) {
            $caracteristicas_disponibles = CaracteristicasSistemas::find()->where('eliminado = 0')->all();

            if(isset($_POST['guardar'])){
                $paquete = new PaquetesSistemas();
                $paquete->nombre = $_POST['nombre'];
                $paquete->color = $_POST['color'];
                if($paquete->save(false)){
                    foreach ($caracteristicas_disponibles as $caracteristica) {
                        $existencia = 0;
                        foreach ($_POST['caracteristicas'] as $id_caracteristica) {
                            if($caracteristica->id == $id_caracteristica)
                                $existencia = 1;
                        }

                        $caracteristica_paquete = new PaquetesCaracteristicas();
                        $caracteristica_paquete->id_paquete = $paquete->id;
                        $caracteristica_paquete->id_caracteristica = $caracteristica->id;
                        $caracteristica_paquete->tipo = $existencia;
                        $caracteristica_paquete->eliminado = 0;
                        $caracteristica_paquete->save(false);
                    }
                }

                return $this->redirect(['pagina/sistemas']);
            }

            return $this->render('nuevo_paquete', [
                'caracteristicas_disponibles' => $caracteristicas_disponibles,
            ]);

          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarPaquete($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][125])) {
            $paquete = PaquetesSistemas::findOne($id);
            $caracteristicas_disponibles = CaracteristicasSistemas::find()->where('eliminado = 0')->all();

            if(isset($_POST['guardar'])){
                $paquete->nombre = $_POST['nombre'];
                $paquete->color = $_POST['color'];
                if($paquete->save(false)){
                    PaquetesCaracteristicas::updateAll(['eliminado' => 1], 'id_paquete = '.$id.' AND eliminado = 0');
                    foreach ($caracteristicas_disponibles as $caracteristica) {
                        $existencia = 0;
                        foreach ($_POST['caracteristicas'] as $id_caracteristica) {
                            if($caracteristica->id == $id_caracteristica)
                                $existencia = 1;
                        }

                        $caracteristica_paquete = PaquetesCaracteristicas::find()->where('id_paquete = '.$id.' AND id_caracteristica = '.$caracteristica->id)->one();
                        if(!$caracteristica_paquete){
                            $caracteristica_paquete = new PaquetesCaracteristicas();
                        }
                        $caracteristica_paquete->id_paquete = $paquete->id;
                        $caracteristica_paquete->id_caracteristica = $caracteristica->id;
                        $caracteristica_paquete->tipo = $existencia;
                        $caracteristica_paquete->eliminado = 0;
                        $caracteristica_paquete->save(false);
                    }
                }

                return $this->redirect(['pagina/sistemas']);
            }

            return $this->render('editar_paquete', [
                'paquete' => $paquete,
                'caracteristicas_disponibles' => $caracteristicas_disponibles,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminarPaquete($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][126])) {
            $paquete = PaquetesSistemas::findOne($id);
            $paquete->eliminado = 1;
            $paquete->save(false);

            return $this->redirect(['pagina/sistemas']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionAprende()
    {
        try {
          if (isset(Yii::$app->session['permisos'][127])) {
            $modeloTemas = Temas::find()->where('eliminado = 0');
            $temasDataProvider = new ActiveDataProvider([
                'query' => $modeloTemas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            $web_hiker = WebHiker::findOne('5');

            if (isset(Yii::$app->session['permisos'][134])) {
              if(isset($_POST['guardar'])){
                  $web_hiker->nombre = $_POST['nombre_seccion'];
                  $web_hiker->titulo = $_POST['titulo_seccion'];
                  $web_hiker->descripcion = $_POST['descripcion'];
                  $web_hiker->save(false);
              }
            }

            return $this->render('aprende', [
                'web_hiker' => $web_hiker,
                'temasDataProvider' => $temasDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevoTema()
    {
        try {
          if (isset(Yii::$app->session['permisos'][128])) {
            if(isset($_POST['guardar'])){
                $tema = new Temas();
                $tema->nombre = $_POST['nombre'];
                $tema->previa = $_POST['previa'];
                $tema->contenido = $_POST['contenido'];
                $tema->fecha = date('Y-m-d H:i:s');
                if($tema->save(false)){
                    if(isset($_FILES['imagen']['type'])){
                        $validextensions = array('jpeg', 'jpg', 'png');
                        $temporary = explode('.', $_FILES['imagen']['name']);
                        $file_extension = end($temporary);
                        if (((strtolower($_FILES['imagen']['type']) == 'image/jpg') || (strtolower($_FILES['imagen']['type']) == 'image/jpeg') || (strtolower($_FILES['imagen']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                            if ($_FILES['imagen']['error'] > 0){
                                //error al cargar
                            }else{
                                if(file_exists($tema->getUrl())){
                                    $tema->deleteImage();
                                }
                                $sourcePath = $_FILES['imagen']['tmp_name'];
                                $targetPath = $tema->getPath();
                                if(move_uploaded_file($sourcePath,$targetPath)){
                                    //buena carga
                                }else{
                                    //error al guardar
                                }
                            }
                        }else{
                            //error al tipo de imagen
                        }
                    }
                }

                return $this->redirect(['pagina/aprende']);
            }

            return $this->render('nuevo_tema');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarTema($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][128])) {
            $tema = Temas::findOne($id);

            if(isset($_POST['guardar'])){
                $tema->nombre = $_POST['nombre'];
                $tema->previa = $_POST['previa'];
                $tema->contenido = $_POST['contenido'];
                if($tema->save(false)){
                    if(isset($_FILES['imagen']['type'])){
                        $validextensions = array('jpeg', 'jpg', 'png');
                        $temporary = explode('.', $_FILES['imagen']['name']);
                        $file_extension = end($temporary);
                        if (((strtolower($_FILES['imagen']['type']) == 'image/jpg') || (strtolower($_FILES['imagen']['type']) == 'image/jpeg') || (strtolower($_FILES['imagen']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                            if ($_FILES['imagen']['error'] > 0){
                                //error al cargar
                            }else{
                                if(file_exists($tema->getUrl())){
                                    $tema->deleteImage();
                                }
                                $sourcePath = $_FILES['imagen']['tmp_name'];
                                $targetPath = $tema->getPath();
                                if(move_uploaded_file($sourcePath,$targetPath)){
                                    //buena carga
                                }else{
                                    //error al guardar
                                }
                            }
                        }else{
                            //error al tipo de imagen
                        }
                    }
                }

                return $this->redirect(['pagina/aprende']);
            }

            return $this->render('editar_tema', [
                'tema' => $tema,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminarTema($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][128])) {
            $tema = Temas::findOne($id);
            $tema->eliminado = 1;
            $tema->save(false);

            return $this->redirect(['pagina/aprende']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

}
