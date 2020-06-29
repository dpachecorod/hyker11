<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ParametrosMision;
use common\models\RespuestasMision;
use common\models\RespuestasProposito;
use common\components\Validaciones;


class MisionController extends Controller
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
                        'actions' => ['instrucciones', 'mision', 'proposito',
                        'guardar-mision', 'guardar-proposito', 'sig-seccion',
                        'reporte-mision', 'reporte-proposito',],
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
        if ($total->competencias(2) == 4) {
          $seccion = SeccionesHiker::findOne('7');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/competencias/instrucciones']);
        }
    }


    public function actionMision()
    {
        $this->layout = 'dashboard_pr';
        $total = new Validaciones();

        if ($total->competencias(2) == 4) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $parametros = ParametrosMision::findOne('1');

          return $this->render('mision', [
              'mision' => $mision,
              'parametros' => $parametros,
          ]);
        } else {
          return $this->redirect(['/competencias/instrucciones']);
        }
    }

    public function actionGuardarMision()
    {

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

        if(isset($_POST['guardar'])){
            if(\Yii::$app->user->getIdentity()->id_tipo_cliente == 1){
              if(!$mision)
                  $mision = new RespuestasMision();
              $mision->id_planeacion = $planeacion->id;
              $mision->pregunta_1 = $_POST['pregunta_1'];
              $mision->pregunta_2 = $_POST['pregunta_2'];
              $mision->pregunta_3 = $_POST['pregunta_3'];
              $mision->pregunta_4 = $_POST['pregunta_4'];
              $mision->mision = $_POST['mision'];
              $mision->save(false);
            }
        }

        return $this->redirect('proposito');
    }

    public function actionProposito()
    {
        $this->layout = 'dashboard_pr';
        $total = new Validaciones();

        if ($total->competencias(2) == 4) {
          $bandera = $total->mision(2);
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $parametros = ParametrosMision::findOne('1');

          return $this->render('proposito', [
              'proposito' => $proposito,
              'parametros' => $parametros,
              'bandera' => $bandera,
          ]);
        } else {
          return $this->redirect(['/competencias/instrucciones']);
        }
    }

    public function actionGuardarProposito()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

        if(isset($_POST['guardar'])){
            if(\Yii::$app->user->getIdentity()->id_tipo_cliente == 1){
                if(!$proposito)
                    $proposito = new RespuestasProposito();
                $proposito->id_planeacion = $planeacion->id;
                $proposito->pregunta_1 = $_POST['pregunta_1'];
                $proposito->pregunta_2 = $_POST['pregunta_2'];
                $proposito->pregunta_3 = $_POST['pregunta_3'];
                $proposito->pregunta_4 = $_POST['pregunta_4'];
                $proposito->pregunta_5 = $_POST['pregunta_5'];
                $proposito->pregunta_6 = $_POST['pregunta_6'];
                $proposito->save(false);
            }
        }

        return $this->redirect('proposito');
    }

    public function actionReporteMision(){
      $total = new Validaciones();

      if ($total->competencias(2) == 4) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $parametros = ParametrosMision::findOne('1');

        return $this->render('reporte_mision', [
            'mision' => $mision,
            'parametros' => $parametros,
        ]);
      } else {
        return $this->redirect(['/competencias/instrucciones']);
      }
    }

    public function actionReporteProposito(){
      $total = new Validaciones();

      if ($total->competencias(2) == 4) {
        $bandera = $total->mision(2);
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $parametros = ParametrosMision::findOne('1');

        return $this->render('reporte_proposito', [
            'proposito' => $proposito,
            'parametros' => $parametros,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/competencias/instrucciones']);
      }
    }

    public function actionReporteMisionGeneral(){
      $total = new Validaciones();

      if ($total->competencias(2) == 4) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $parametros = ParametrosMision::findOne('1');

          return $this->render('reporte_m_general', [
            'mision' => $mision,
            'parametros' => $parametros,
          ]);
        }
      } else {
        return $this->redirect(['/competencias/instrucciones']);
      }
    }

    public function actionReportePropositoGeneral(){
      $total = new Validaciones();

      if ($total->competencias(2) == 4) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $bandera = $total->mision(2);
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
          $parametros = ParametrosMision::findOne('1');

          return $this->render('reporte_p_general', [
            'proposito' => $proposito,
            'parametros' => $parametros,
            'bandera' => $bandera,
          ]);
        }
      } else {
        return $this->redirect(['/competencias/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-mision'])) {
        $total = new Validaciones();
        $total->mision(1);
      }
    }
}
