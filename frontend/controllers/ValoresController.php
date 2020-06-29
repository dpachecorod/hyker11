<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\db\Query;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\Valores;
use common\models\ParametrosValores;
use common\models\UsuariosClientes;
use common\models\AplicacionValores;
use common\models\Planeaciones;
use common\components\Validaciones;


class ValoresController extends Controller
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
                        'actions' => ['instrucciones', 'valores', 'guardar-valores',
                        'aplicar', 'guardar-reflexion','resumen', 'sig-seccion',
                        'reporte', 'reporte-general',],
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

        if($total->vision(2) == true){
          $seccion = SeccionesHiker::findOne('9');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/vision/instrucciones']);
        }
    }

    public function actionValores()
    {
      $total = new Validaciones();

      if($total->vision(2) == true){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $parametros_valores = ParametrosValores::findOne('1');

        $cantidad_valores = 0;
        switch ($cliente->obtenerIdTipoEmpresa()) {
            case '1':
                $cantidad_valores = $parametros_valores->micro_valores;
                break;

            case '2':
                $cantidad_valores = $parametros_valores->peque_valores;
                break;

            case '3':
                $cantidad_valores = $parametros_valores->media_valores;
                break;
        }

        $id = array();
        $valor = array();
        $definicion = array();
        $total_valores_vacios = 0;
        $total_definiciones_vacios = 0;

        for ($i = 1; $i <= $cantidad_valores; $i++) {
            $id[] = '0';
            $valor[] = '';
            $definicion[] = '';
        }

        $valores = Valores::find()->where('id_planeacion  = '.$planeacion->id.' AND (definicion NOT LIKE "" or valor not like "") AND eliminado = 0')->all();
        foreach ($valores as $key_valor => $valor_individual) {
            $id[$key_valor] = $valor_individual->id;
            $valor[$key_valor] = $valor_individual->valor;
            $definicion[$key_valor] = $valor_individual->definicion;
        }

        foreach ($valor as $contenido_valor) {
            if($contenido_valor == '')
                $total_valores_vacios++;
        }

        foreach ($definicion as $contenido_definicion) {
            if($contenido_definicion == '')
                $total_definiciones_vacios++;
        }

        $valores = Valores::find()->where('id_planeacion  = '.$planeacion->id.' AND eliminado = 0')->all();

        return $this->render('valores', [
            'id' => $id,
            'valor' => $valor,
            'definicion' => $definicion,
            'cantidad_valores' => $cantidad_valores,
            'total_valores_vacios' => $total_valores_vacios,
            'total_definiciones_vacios' => $total_definiciones_vacios,
        ]);
      } else {
        return $this->redirect(['/vision/instrucciones']);
      }
    }

    public function actionGuardarValores()
    {

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if(isset($_POST['valor'])){
          if(\Yii::$app->user->getIdentity()->id_tipo_cliente == 1){
            foreach ($_POST['valor'] as $key_valor => $valor_elegido) {
              if(str_replace(' ', '', $_POST['valor'][$key_valor]) != ''){
                if($_POST['id'][$key_valor] == '0'){
                    $valor_elegido = new Valores();
                    $valor_elegido->id_planeacion = $planeacion->id;
                }else{
                  $valor_elegido = Valores::findOne($_POST['id'][$key_valor]);
                }
                $valor_elegido->valor = $_POST['valor'][$key_valor];
                $valor_elegido->definicion = $_POST['definicion'][$key_valor];
                $valor_elegido->eliminado = 0;
                $valor_elegido->save(false);
              }
            }
          }
        }

       return $this->redirect('aplicar');
    }

    public function actionAplicar()
    {
      $total = new Validaciones();
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $respuestas = array();

      if($total->vision(2) == true){
          $ap_v = AplicacionValores::find()->where('id_usuario = '.\Yii::$app->user->getIdentity()->id.' and eliminado = 0')->all();
          $valores = Valores::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
          foreach ($valores as $id => $value) {
            $respuestas[$value['id']]['id_valor'] = $value['id'];
            $respuestas[$value['id']]['valor'] = $value['valor'];
            $respuestas[$value['id']]['id'] = '';
            $respuestas[$value['id']]['clientes'] = '';
            $respuestas[$value['id']]['proveedores'] = '';
            $respuestas[$value['id']]['colaboradores'] = '';
          }
          foreach ($ap_v as $key => $value) {
            $respuestas[$value['id_valor']]['id'] = $value['id'];
            $respuestas[$value['id_valor']]['clientes'] = $value['clientes'];
            $respuestas[$value['id_valor']]['proveedores'] = $value['proveedores'];
            $respuestas[$value['id_valor']]['colaboradores'] = $value['colaboradores'];
          }

          // echo "<pre>";
          // print_r($respuestas);
          // exit();
          return $this->render('aplicar', [
              'valores' => $respuestas,
          ]);
      } else {
        return $this->redirect(['/vision/instrucciones']);
      }
    }

    public function actionGuardarReflexion()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if(isset($_POST['id'])){

            foreach ($_POST['clientes'] as $key_valor => $valor_elegido) {

                $valor_elegido = AplicacionValores::find()
                  ->where('id = '.$_POST['id'][$key_valor].' AND eliminado = 0')->one();

                if(empty($valor_elegido)){
                  $valor_elegido = new AplicacionValores();
                  $valor_elegido->id_valor = $_POST['id_valor'][$key_valor];
                  $valor_elegido->id_usuario = \Yii::$app->user->getIdentity()->id;
                }

                $valor_elegido->clientes = $_POST['clientes'][$key_valor];
                $valor_elegido->proveedores = $_POST['proveedores'][$key_valor];
                $valor_elegido->colaboradores = $_POST['colaboradores'][$key_valor];
                $valor_elegido->eliminado = 0;
                $valor_elegido->save(false);
            }
        }

        return $this->redirect('resumen');
    }

    public function actionResumen(){
      $total = new Validaciones();

      if($total->vision(2) == true){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $bandera = $total->valores(2);

        $query = new Query;
          $query->select([
                  'av.id',
                  'av.id_valor',
                  'av.clientes',
                  'av.proveedores',
                  'av.colaboradores',
                  'v.valor',
                  'uc.nombre',
                  'uc.apellido'])
              ->from('aplicacion_valores av')
              ->join('INNER JOIN', 'usuarios_clientes uc',
                          'uc.id = av.id_usuario')
              ->join('INNER JOIN', 'valores v',
                          'av.id_valor = v.id')
              ->where('uc.id_cliente = '.$planeacion->id_cliente."
              AND (clientes != '' or proveedores != '' or colaboradores != '')");
          $command = $query->createCommand();
          $model = $command->queryAll();

          $query2 = new Query;
            $query2->select([
                    'v.valor',
                    'av.id_valor'])/*->distinct()*/
                ->from('aplicacion_valores av')
                ->join('INNER JOIN', 'usuarios_clientes uc',
                            'uc.id = av.id_usuario')
                ->join('INNER JOIN', 'valores v',
                            'av.id_valor = v.id')
                ->where('uc.id_cliente = '.$planeacion->id_cliente)
                ->groupBy('v.id');
            $command2 = $query2->createCommand();
            $model2 = $command2->queryAll();

        return $this->render('resumen', [
          'valores' => $model,
          'valCount' => $model2,
          'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/vision/instrucciones']);
      }
    }

    public function actionReporte(){
      $total = new Validaciones();
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $valores_apl = array();
      $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
      $parametros_valores = ParametrosValores::findOne('1');

      if($total->vision(2) == true){
          $ap_v = AplicacionValores::find()->where('id_usuario = '.\Yii::$app->user->getIdentity()->id.' and eliminado = 0')->all();
          $resp = Valores::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
          // echo "<pre>";
          // print_r(count($resp));
          // exit();
          foreach ($resp as $id => $value) {
            $valores_apl[$value['id']]['id_valor'] = $value['id'];
            $valores_apl[$value['id']]['valor'] = $value['valor'];
            $valores_apl[$value['id']]['id'] = '';
            $valores_apl[$value['id']]['clientes'] = '';
            $valores_apl[$value['id']]['proveedores'] = '';
            $valores_apl[$value['id']]['colaboradores'] = '';
          }
          foreach ($ap_v as $key => $value) {
            $valores_apl[$value['id_valor']]['id'] = $value['id'];
            $valores_apl[$value['id_valor']]['clientes'] = $value['clientes'];
            $valores_apl[$value['id_valor']]['proveedores'] = $value['proveedores'];
            $valores_apl[$value['id_valor']]['colaboradores'] = $value['colaboradores'];
          }

          // // *****  DEFINICIONES  ****
          $cantidad_valores = 0;
          switch ($cliente->obtenerIdTipoEmpresa()) {
              case '1':
                  $cantidad_valores = $parametros_valores->micro_valores;
                  break;

              case '2':
                  $cantidad_valores = $parametros_valores->peque_valores;
                  break;

              case '3':
                  $cantidad_valores = $parametros_valores->media_valores;
                  break;
          }

          $definicion = array();
          $total_valores_vacios = 0;
          $total_definiciones_vacios = 0;

          for ($i = 1; $i <= $cantidad_valores; $i++) {
              $definicion[] = '';
          }

          $valores = Valores::find()->where('id_planeacion  = '.$planeacion->id.' AND (definicion NOT LIKE "" or valor not like "") AND eliminado = 0')->all();
          foreach ($valores as $key_valor => $valor_individual) {
              $definicion[$key_valor] = $valor_individual->definicion;
          }


          return $this->render('reporte', [
              'valores_apl' => $valores_apl,
              'definicion' => $definicion,
          ]);

      } else {
        return $this->redirect(['/vision/instrucciones']);
      }

    }

    public function actionReporteGeneral(){
      $total = new Validaciones();
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $valores_apl = array();
      $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
      $parametros_valores = ParametrosValores::findOne('1');

      if($total->vision(2) == true){
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $ap_v = UsuariosClientes::find()->select(['usuarios_clientes.id AS us_id', 'usuarios_clientes.nombre', 'usuarios_clientes.apellido', 'aplicacion_valores.id', 'aplicacion_valores.clientes', 'aplicacion_valores.proveedores', 'aplicacion_valores.colaboradores', 'valores.id AS val_id', 'valores.valor'])
          ->innerJoin('aplicacion_valores', '`usuarios_clientes`.`id` = `aplicacion_valores`.`id_usuario`')
          ->innerJoin('valores', '`valores`.`id_planeacion` = '.$planeacion->id)
          ->where('usuarios_clientes.id_cliente = '.$planeacion->id_cliente.' AND aplicacion_valores.eliminado = 0 AND valores.id = aplicacion_valores.id_valor')
          ->orderBY('val_id')->asArray()->all();

          // // *****  DEFINICIONES  ****
          $cantidad_valores = 0;
          switch ($cliente->obtenerIdTipoEmpresa()) {
            case '1':
            $cantidad_valores = $parametros_valores->micro_valores;
            break;

            case '2':
            $cantidad_valores = $parametros_valores->peque_valores;
            break;

            case '3':
            $cantidad_valores = $parametros_valores->media_valores;
            break;
          }

          $definicion = array();
          $total_valores_vacios = 0;
          $total_definiciones_vacios = 0;

          for ($i = 1; $i <= $cantidad_valores; $i++) {
            $definicion[] = '';
          }

          $valores = Valores::find()->where('id_planeacion  = '.$planeacion->id.' AND (definicion NOT LIKE "" or valor not like "") AND eliminado = 0')->all();
          foreach ($valores as $key_valor => $valor_individual) {
            $definicion[$key_valor] = $valor_individual->definicion;
          }


          return $this->render('reporte_general', [
            'valores_apl' => $ap_v,
            'definicion' => $definicion,
          ]);
        }

      } else {
        return $this->redirect(['/vision/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-valores'])) {
        $total = new Validaciones();
        $total->valores(1);
      }
    }
}
