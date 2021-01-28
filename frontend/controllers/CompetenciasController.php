<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasCompetencias;
use common\models\Competencias;
use common\models\Competidores;
use common\models\PromesasMarca;
use common\components\Validaciones;

class CompetenciasController extends Controller
{
    public $enableCsrfValidation = false;

    public $layout = 'dashboard';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['instrucciones', 'clientes', 'empresa',
                        'competencia', 'resumen', 'grafica', 'obtener-datos-graficas',
                        'eliminar-competencia', 'sig-seccion', 'reporte',],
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

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionInstrucciones()
    {
        $this->layout = 'dashboard_sb';
        $total = new Validaciones();
        if ($total->foda(2) == 4) {
          $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

          $seccion = SeccionesHiker::findOne('6');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
              'tipo_usuario' => $tipo_usuario,
          ]);
        } else {
          return $this->redirect(['/foda/instrucciones']);
        }
    }

    public function actionClientes()
    {
        $total = new Validaciones();
        //Validación de FODA
        if ($total->foda(2) == 4) {
          $id_planeacion = 0;
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
          $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

          if ($tipo_usuario == 1) {
            if($planeacion)
                $id_planeacion = $planeacion->id;

            $competencias_1 = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = 1 AND eliminado = 0')->count();
            if($competencias_1 == 0){
                for ($i=0; $i < 3; $i++) {
                    $nueva_competencia = new Competencias();
                    $nueva_competencia->id_planeacion = $id_planeacion;
                    $nueva_competencia->tipo = '1';
                    $nueva_competencia->descripcion = '';
                    $nueva_competencia->importancia = '0';
                    $nueva_competencia->eliminado = '0';
                    $nueva_competencia->save(false);
                }
            }

            $competencias_2 = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = 2 AND eliminado = 0')->count();
            if($competencias_2 == 0){
                for ($i=0; $i < 3; $i++) {
                    $nueva_competencia = new Competencias();
                    $nueva_competencia->id_planeacion = $id_planeacion;
                    $nueva_competencia->tipo = '2';
                    $nueva_competencia->descripcion = '';
                    $nueva_competencia->importancia = '0';
                    $nueva_competencia->eliminado = '0';
                    $nueva_competencia->save(false);
                }
            }

            $competencias_3 = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = 3 AND eliminado = 0')->count();
            if($competencias_3 == 0){
                for ($i=0; $i < 3; $i++) {
                    $nueva_competencia = new Competencias();
                    $nueva_competencia->id_planeacion = $id_planeacion;
                    $nueva_competencia->tipo = '3';
                    $nueva_competencia->descripcion = '';
                    $nueva_competencia->importancia = '0';
                    $nueva_competencia->eliminado = '0';
                    $nueva_competencia->save(false);
                }
            }

            $competencias_4 = Competencias::find()->where('id_planeacion = '.$id_planeacion.' AND tipo = 4 AND eliminado = 0')->count();
            if($competencias_4 == 0){
                for ($i=0; $i < 3; $i++) {
                    $nueva_competencia = new Competencias();
                    $nueva_competencia->id_planeacion = $id_planeacion;
                    $nueva_competencia->tipo = '4';
                    $nueva_competencia->descripcion = '';
                    $nueva_competencia->importancia = '0';
                    $nueva_competencia->eliminado = '0';
                    $nueva_competencia->save(false);
                }
            }

            $competidores = Competidores::find()->where('id_planeacion = '.$id_planeacion.' AND eliminado = 0')->count();
            if($competidores == 0){
                for ($i=0; $i < 3; $i++) {
                    $nuevo_competidor = new Competidores();
                    $nuevo_competidor->id_planeacion = $id_planeacion;
                    $nuevo_competidor->orden = $i + 1;
                    $nuevo_competidor->nombre = '';
                    $nuevo_competidor->eliminado = '0';
                    $nuevo_competidor->save(false);
                }
            }

            $promesa = PromesasMarca::find()->where('id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
            if(!$promesa){
                $promesa = new PromesasMarca();
                $promesa->id_planeacion = $id_planeacion;
                $promesa->promesa = '';
                $promesa->save(false);
            }


            if(isset($_POST['guardar'])){
                if(isset($_POST['competencia']['1'])){
                    foreach ($_POST['competencia']['1'] as $id_competencia => $competencia) {
                        $editar_competencia = Competencias::findOne($id_competencia);
                        $editar_competencia->descripcion = $competencia;
                        // $editar_competencia->importancia = $_POST['valor']['1'][$id_competencia];
                        $editar_competencia->eliminado = '0';
                        $editar_competencia->save(false);
                    }
                }

                if(isset($_POST['competencia']['2'])){
                    foreach ($_POST['competencia']['2'] as $id_competencia => $competencia) {
                        $editar_competencia = Competencias::findOne($id_competencia);
                        $editar_competencia->descripcion = $competencia;
                        // $editar_competencia->importancia = $_POST['valor']['2'][$id_competencia];
                        $editar_competencia->eliminado = '0';
                        $editar_competencia->save(false);
                    }
                }

                if(isset($_POST['competencia']['3'])){
                    foreach ($_POST['competencia']['3'] as $id_competencia => $competencia) {
                        $editar_competencia = Competencias::findOne($id_competencia);
                        $editar_competencia->descripcion = $competencia;
                        // $editar_competencia->importancia = $_POST['valor']['3'][$id_competencia];
                        $editar_competencia->eliminado = '0';
                        $editar_competencia->save(false);
                    }
                }

                if(isset($_POST['competencia']['4'])){
                    foreach ($_POST['competencia']['4'] as $id_competencia => $competencia) {
                        $editar_competencia = Competencias::findOne($id_competencia);
                        $editar_competencia->descripcion = $competencia;
                        // $editar_competencia->importancia = $_POST['valor']['4'][$id_competencia];
                        $editar_competencia->eliminado = '0';
                        $editar_competencia->save(false);
                    }
                }

                //Nuevos valores
                if(isset($_POST['nueva_competencia']['1'])){
                    foreach ($_POST['nueva_competencia']['1'] as $id_competencia => $competencia) {
                        $nueva_competencia = new Competencias();
                        $nueva_competencia->id_planeacion = $id_planeacion;
                        $nueva_competencia->tipo = '1';
                        $nueva_competencia->descripcion = $competencia;
                        $nueva_competencia->importancia = isset($_POST['nuevo_valor']['1'][$id_competencia]) ? $_POST['nuevo_valor']['1'][$id_competencia] : '0';
                        $nueva_competencia->eliminado = '0';
                        $nueva_competencia->save(false);
                    }
                }

                if(isset($_POST['nueva_competencia']['2'])){
                    foreach ($_POST['nueva_competencia']['2'] as $id_competencia => $competencia) {
                        $nueva_competencia = new Competencias();
                        $nueva_competencia->id_planeacion = $id_planeacion;
                        $nueva_competencia->tipo = '2';
                        $nueva_competencia->descripcion = $competencia;
                        $nueva_competencia->importancia = isset($_POST['nuevo_valor']['2'][$id_competencia]) ? $_POST['nuevo_valor']['2'][$id_competencia] : '0';
                        $nueva_competencia->eliminado = '0';
                        $nueva_competencia->save(false);
                    }
                }

                if(isset($_POST['nueva_competencia']['3'])){
                    foreach ($_POST['nueva_competencia']['3'] as $id_competencia => $competencia) {
                        $nueva_competencia = new Competencias();
                        $nueva_competencia->id_planeacion = $id_planeacion;
                        $nueva_competencia->tipo = '3';
                        $nueva_competencia->descripcion = $competencia;
                        $nueva_competencia->importancia = isset($_POST['nuevo_valor']['3'][$id_competencia]) ? $_POST['nuevo_valor']['3'][$id_competencia] : '0';
                        $nueva_competencia->eliminado = '0';
                        $nueva_competencia->save(false);
                    }
                }

                if(isset($_POST['nueva_competencia']['4'])){
                    foreach ($_POST['nueva_competencia']['4'] as $id_competencia => $competencia) {
                        $nueva_competencia = new Competencias();
                        $nueva_competencia->id_planeacion = $id_planeacion;
                        $nueva_competencia->tipo = '4';
                        $nueva_competencia->descripcion = $competencia;
                        $nueva_competencia->importancia = isset($_POST['nuevo_valor']['4'][$id_competencia]) ? $_POST['nuevo_valor']['4'][$id_competencia] : '0';
                        $nueva_competencia->eliminado = '0';
                        $nueva_competencia->save(false);
                    }
                }

                return $this->redirect(['competencias/empresa']);
            }

            $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
            $areasDataProvider = new ActiveDataProvider([
                'query' => $areas_competencias,
                'pagination' => false,
            ]);

            return $this->render('clientes', [
                'areasDataProvider' => $areasDataProvider,
            ]);
          } else {
            return $this->redirect(['competencias/resumen']);
          }
        } else {
          return $this->redirect(['/foda/instrucciones']);
        }
    }

    public function actionEmpresa()
    {
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if ($tipo_usuario == 1) {
          if($planeacion)
              $id_planeacion = $planeacion->id;

          if(isset($_POST['guardar'])){
              if(isset($_POST['valor']['1'])){
                  foreach ($_POST['valor']['1'] as $id_competencia => $calificacion) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      $editar_competencia->cal_empresa = $calificacion;
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['valor']['2'])){
                  foreach ($_POST['valor']['2'] as $id_competencia => $calificacion) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      $editar_competencia->cal_empresa = $calificacion;
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['valor']['3'])){
                  foreach ($_POST['valor']['3'] as $id_competencia => $calificacion) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      $editar_competencia->cal_empresa = $calificacion;
                      $editar_competencia->save(false);
                  }
              }
              if(isset($_POST['valor']['4'])){
                  foreach ($_POST['valor']['4'] as $id_competencia => $calificacion) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      $editar_competencia->cal_empresa = $calificacion;
                      $editar_competencia->save(false);
                  }
              }

              return $this->redirect(['competencias/competencia']);
          }

          $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
          $areasDataProvider = new ActiveDataProvider([
              'query' => $areas_competencias,
              'pagination' => false,
          ]);

          return $this->render('empresa', [
              'areasDataProvider' => $areasDataProvider,
          ]);
        } else {
          return $this->redirect(['competencias/resumen']);
        }
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }
    }

    public function actionCompetencia()
    {
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if ($tipo_usuario == 1) {
          if($planeacion)
              $id_planeacion = $planeacion->id;

          if(isset($_POST['guardar'])){
              if(isset($_POST['valor']['1'])){
                  foreach ($_POST['valor']['1'] as $id_competencia => $calificaciones) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      if(isset($_POST['valor']['1'][$id_competencia]['1'])){
                          $editar_competencia->cal_com_1 = $_POST['valor']['1'][$id_competencia]['1'];
                      }
                      if(isset($_POST['valor']['1'][$id_competencia]['2'])){
                          $editar_competencia->cal_com_2 = $_POST['valor']['1'][$id_competencia]['2'];
                      }
                      if(isset($_POST['valor']['1'][$id_competencia]['3'])){
                          $editar_competencia->cal_com_3 = $_POST['valor']['1'][$id_competencia]['3'];
                      }
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['valor']['2'])){
                  foreach ($_POST['valor']['2'] as $id_competencia => $calificaciones) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      if(isset($_POST['valor']['2'][$id_competencia]['1'])){
                          $editar_competencia->cal_com_1 = $_POST['valor']['2'][$id_competencia]['1'];
                      }
                      if(isset($_POST['valor']['2'][$id_competencia]['2'])){
                          $editar_competencia->cal_com_2 = $_POST['valor']['2'][$id_competencia]['2'];
                      }
                      if(isset($_POST['valor']['2'][$id_competencia]['3'])){
                          $editar_competencia->cal_com_3 = $_POST['valor']['2'][$id_competencia]['3'];
                      }
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['valor']['3'])){
                  foreach ($_POST['valor']['3'] as $id_competencia => $calificaciones) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      if(isset($_POST['valor']['3'][$id_competencia]['1'])){
                          $editar_competencia->cal_com_1 = $_POST['valor']['3'][$id_competencia]['1'];
                      }
                      if(isset($_POST['valor']['3'][$id_competencia]['2'])){
                          $editar_competencia->cal_com_2 = $_POST['valor']['3'][$id_competencia]['2'];
                      }
                      if(isset($_POST['valor']['3'][$id_competencia]['3'])){
                          $editar_competencia->cal_com_3 = $_POST['valor']['3'][$id_competencia]['3'];
                      }
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['valor']['4'])){
                  foreach ($_POST['valor']['4'] as $id_competencia => $calificaciones) {
                      $editar_competencia = Competencias::findOne($id_competencia);
                      if(isset($_POST['valor']['4'][$id_competencia]['1'])){
                          $editar_competencia->cal_com_1 = $_POST['valor']['4'][$id_competencia]['1'];
                      }
                      if(isset($_POST['valor']['4'][$id_competencia]['2'])){
                          $editar_competencia->cal_com_2 = $_POST['valor']['4'][$id_competencia]['2'];
                      }
                      if(isset($_POST['valor']['4'][$id_competencia]['3'])){
                          $editar_competencia->cal_com_3 = $_POST['valor']['4'][$id_competencia]['3'];
                      }
                      $editar_competencia->save(false);
                  }
              }

              if(isset($_POST['competidores'])){
                  foreach ($_POST['competidores'] as $orden => $nombre) {
                      $competidor = Competidores::findOne($_POST['id_competidores'][$orden]);
                      $competidor->nombre = $nombre;
                      $competidor->save(false);
                  }
              }

              return $this->redirect(['competencias/resumen']);
          }

          $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
          $areasDataProvider = new ActiveDataProvider([
              'query' => $areas_competencias,
              'pagination' => false,
          ]);

          return $this->render('competencia', [
              'areasDataProvider' => $areasDataProvider,
          ]);
        } else {
          return $this->redirect(['competencias/resumen']);
        }
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }
    }

    public function actionResumen()
    {
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $bandera = $total->competencias(2);

        if($planeacion)
            $id_planeacion = $planeacion->id;

        $promesa = PromesasMarca::find()->where('id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
        if(isset($_POST['guardar'])){
          if ($tipo_usuario == 1) {
            $promesa->promesa = $_POST['promesa'];
            $promesa->save(false);
          }
        }

        $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
        $areasDataProvider = new ActiveDataProvider([
            'query' => $areas_competencias,
            'pagination' => false,
        ]);

        return $this->render('resumen', [
            'promesa' => $promesa,
            'areasDataProvider' => $areasDataProvider,
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }
    }

    public function actionGrafica()
    {
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        $bandera = $total->competencias(2);
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        if($planeacion)
            $id_planeacion = $planeacion->id;

        return $this->render('grafica', [
          'tipo_usuario' => $tipo_usuario,
          'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }
    }

    public function actionObtenerDatosGraficas()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $competencias_detalle = array();
        $valores = array();

        $areas_competencias = AreasCompetencias::find()->where('eliminado = 0')->all();
        $competidores = Competidores::find()->where('id_planeacion = '.$planeacion->id.' AND nombre NOT LIKE "" AND eliminado = 0')->all();
        foreach ($areas_competencias as $area) {
            $competencias = Competencias::find()->where('id_planeacion = '.$planeacion->id.' AND tipo = '.$area->id.' AND eliminado = 0')->all();
            foreach ($competencias as $key_competencia => $competencia) {
                $detalle = array(
                    'id' => $competencia->id,
                    'nombre' => substr($area->nombre, 0, 1).($key_competencia + 1),
                    'empresa' => $competencia->cal_empresa,
                    'total_com' => count($competidores),
                );

                foreach ($competidores as $key_competidor => $competidor) {
                    $detalle['com_'.$key_competidor] = $competencia->{'cal_com_'.$competidor->orden};
                }

                $competencias_detalle[] = $detalle;
            }
        }

        $colores = array('#d87615', '#191919', '#ecc342', '#007bff');

        $valores[] = array(
            'key' => 'empresa',
            'label' => 'Tu empresa',
            'color' => $colores[0],
        );

        foreach ($competidores as $key_competidor => $competidor) {
            $valores[] = array(
                'key' => 'com_'.$key_competidor,
                'label' => $competidor->nombre,
                'color' => $colores[$key_competidor + 1],
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'valores' => $valores,
            'competencias' => $competencias_detalle,
        ];
    }

    public function actionEliminarCompetencia()
    {
        $competencia = Competencias::findOne($_POST['id']);
        $borrado = '0';

        if($competencia){
            $competencia->eliminado = 1;
            if($competencia->save(false))
                $borrado = '1';
            else
                $borrado = '0';
        }else{
            $borrado = '0';
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'borrado' => $borrado,
        ];
    }

    public function actionReporte(){
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $bandera = $total->competencias(2);

        $promesa = PromesasMarca::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

        $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
        $areasDataProvider = new ActiveDataProvider([
            'query' => $areas_competencias,
            'pagination' => false,
        ]);

        return $this->render('reporte', [
            'promesa' => $promesa,
            'areasDataProvider' => $areasDataProvider,
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }

    }

    public function actionReporteGeneral(){
      $total = new Validaciones();

      if ($total->foda(2) == 4) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
          $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
          $bandera = $total->competencias(2);

          $promesa = PromesasMarca::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

          $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
          $areasDataProvider = new ActiveDataProvider([
            'query' => $areas_competencias,
            'pagination' => false,
          ]);

          return $this->render('reporte_general', [
            'promesa' => $promesa,
            'areasDataProvider' => $areasDataProvider,
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
          ]);
        }
      } else {
        return $this->redirect(['/foda/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-comp'])) {
        $total = new Validaciones();
        $total->competencias(1);
      }
    }
}
