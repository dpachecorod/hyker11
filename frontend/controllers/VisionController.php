<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ParametrosVision;
use common\models\RespuestasVision;
use common\components\Validaciones;


class VisionController extends Controller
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
                        'actions' => ['instrucciones', 'vision', 'sig-seccion',
                                      'reporte',],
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

        if($total->mision(2) == true){
          $seccion = SeccionesHiker::findOne('8');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/mision/instrucciones']);
        }
    }

    public function actionVision()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $total = new Validaciones();

        if($total->mision(2) == true){
          $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

          if(isset($_POST['guardar'])){
              if(\Yii::$app->user->getIdentity()->id_tipo_cliente == 1){
                if(!$vision)
                    $vision = new RespuestasVision();
                $vision->id_planeacion = $planeacion->id;
                $vision->vision_25 = $_POST['vision_25'];
                $vision->vision_5 = $_POST['vision_5'];
                $vision->pregunta_1 = $_POST['pregunta_1'];
                $vision->pregunta_2 = $_POST['pregunta_2'];
                $vision->pregunta_3 = $_POST['pregunta_3'];
                $vision->pregunta_4 = $_POST['pregunta_4'];
                $vision->pregunta_5 = $_POST['pregunta_5'];
                $vision->vision = $_POST['vision'];
                $vision->save(false);
              }
          }

          $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $bandera = $total->vision(2);
          $parametros_vision = ParametrosVision::findOne('1');
          $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();

          return $this->render('vision', [
              'vision' => $vision,
              'cliente' => $cliente,
              'parametros_vision' => $parametros_vision,
              'bandera' => $bandera,
          ]);
        } else {
          return $this->redirect(['/mision/instrucciones']);
        }
    }

    public function actionReporte(){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $total = new Validaciones();

      if($total->mision(2) == true){
        $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $parametros_vision = ParametrosVision::findOne('1');
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();

        return $this->render('reporte', [
            'vision' => $vision,
            'cliente' => $cliente,
            'parametros_vision' => $parametros_vision,
        ]);
      } else {
        return $this->redirect(['/mision/instrucciones']);
      }
    }

    public function actionReporteGeneral(){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $total = new Validaciones();

      if($total->mision(2) == true){
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {

          $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $parametros_vision = ParametrosVision::findOne('1');
          $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();

          return $this->render('reporte_general', [
            'vision' => $vision,
            'cliente' => $cliente,
            'parametros_vision' => $parametros_vision,
          ]);
        }
      } else {
        return $this->redirect(['/mision/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-vision'])) {
        $total = new Validaciones();
        $total->vision(1);
      }
    }
}
