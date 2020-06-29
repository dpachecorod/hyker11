<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\InstruccionesSeguimiento;
use common\models\Usuarios;
use common\models\Funciones;

/**
 * BienvenidaController implements the CRUD actions for Bienvenida model.
 */

class SeguimientoController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['instrucciones', 'editar-instrucciones'],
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

    public function actionInstrucciones()
    {
        try {
          if (isset(Yii::$app->session['permisos'][141])) {
            $instr = InstruccionesSeguimiento::find()->where('id = 1')->one();

            return $this->render('instrucciones', [
                'instrucciones' => $instr,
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

    public function actionEditarInstrucciones(){
      try {
        if (isset(Yii::$app->session['permisos'][143])) {

          if (isset($_POST['editar'])) {
            $instr = InstruccionesSeguimiento::find()->where('id = 1')->one();

            if ($instr) {

              $instr->objetivo = $_POST['obj'];
              $instr->indicador = $_POST['ind'];
              $instr->meta = $_POST['meta'];
              $instr->mes = $_POST['mes'];
              $instr->total = $_POST['total'];


              if ($instr->save()) {
                return $this->render('instrucciones', [
                    'instrucciones' => $instr,
                    'msj' => 'Se registró de forma correcta.',
                ]);
              } else {
                return $this->render('admin');
              }
            }
          }

          return $this->render('instrucciones', [
              'instrucciones' => $instr,
              'msj' => 'Se registró de forma correcta.',
          ]);
        }

        $instr = InstruccionesSeguimiento::find()->where('id = 1')->one();

        return $this->render('instrucciones', [
            'instrucciones' => $instr,
        ]);
      } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
      }
    }
}
