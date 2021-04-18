<?php
namespace frontend\controllers;

use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;

use common\models\ClientesLoginForm;
use common\models\UsuariosClientes;
use common\models\FuncionesClientes;
use common\models\SlidesInicio;
use common\models\Nosotros;
use common\models\Servicios;
use common\models\Registrate;
use common\models\Sistemas;
use common\models\PaquetesSistemas;
use common\models\CaracteristicasSistemas;
use common\models\Temas;
use common\models\WebHiker;
use common\models\Paquetes;

use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup', 'contact'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
                'denyCallback' => function($rule, $action){
                    var_dump($action);
                    //return $action->controller->redirect('login');
                },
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

    public function actionIndex()
    {
        $modeloSlidesInicio = SlidesInicio::find()->where('eliminado = 0')->orderBy(['orden' => SORT_ASC]);
        $slidesInicioDataProvider = new ActiveDataProvider([
            'query' => $modeloSlidesInicio,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $nosotros = Nosotros::findOne('1');

        $modeloServicios = Servicios::find()->where('eliminado = 0');
        $serviciosDataProvider = new ActiveDataProvider([
            'query' => $modeloServicios,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $registrate = Registrate::findOne('1');

        $sistemas = Sistemas::findOne('1');
        $paquetes = Paquetes::find()
        ->where('eliminado = 0' )
        ->all();
        $caracteristicas = CaracteristicasSistemas::find()->where('eliminado = 0')->all();

        $modeloTemas = Temas::find()->where('eliminado = 0');
        $temasDataProvider = new ActiveDataProvider([
            'query' => $modeloTemas,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $web_hiker_1 = WebHiker::findOne('1');
        $web_hiker_2 = WebHiker::findOne('2');
        $web_hiker_3 = WebHiker::findOne('3');
        $web_hiker_4 = WebHiker::findOne('4');
        $web_hiker_5 = WebHiker::findOne('5');
        $web_hiker_6 = WebHiker::findOne('6');
        $web_hiker_7 = WebHiker::findOne('7');

        return $this->render('index', [
            'slidesInicioDataProvider' => $slidesInicioDataProvider,
            'nosotros' => $nosotros,
            'serviciosDataProvider' => $serviciosDataProvider,
            'registrate' => $registrate,
            'sistemas' => $sistemas,
            'paquetes' => $paquetes,
            'caracteristicas' => $caracteristicas,
            'temasDataProvider' => $temasDataProvider,
            'web_hiker_1' => $web_hiker_1,
            'web_hiker_2' => $web_hiker_2,
            'web_hiker_3' => $web_hiker_3,
            'web_hiker_4' => $web_hiker_4,
            'web_hiker_5' => $web_hiker_5,
            'web_hiker_6' => $web_hiker_6,
            'web_hiker_7' => $web_hiker_7,
        ]);
    }

    public function actionServicio($id)
    {
        $this->layout = 'main_detalle';

        $servicio = Servicios::findOne($id);

        return $this->render('servicio', [
            'servicio' => $servicio,
        ]);
    }

    public function actionTema($id)
    {
        $this->layout = 'main_tema';

        $tema = Temas::findOne($id);

        return $this->render('tema', [
            'tema' => $tema,
        ]);
    }

    public function actionRegistrar()
    {
        $seccion_registrar = new WebHiker();
        $seccion_registrar->enviarRegistroCorreo($_POST);
        return $this->redirect(['site/index']);   
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            //return $this->goHome();
            return $this->redirect(['plataforma/index']);
        }

        $model = new ClientesLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
            Yii::$app->session['tipo'] = $usuario->id_tipo_cliente;
            Yii::$app->session->setFlash('success', 'Sesión iniciada, bienvenido.');
            return $this->redirect(['plataforma/index']);
            //return $this->goBack();
        } else {
            $model->password = '';

            Yii::$app->session->setFlash('error', 'Datos de acceso incorrectos.');

            /*return $this->render('login', [
                'model' => $model,
            ]);*/
            return $this->redirect(['plataforma/index']);
        }
       
    }


    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }


    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            if ($user = $model->signup()) {
                if (Yii::$app->getUser()->login($user)) {
                    return $this->goHome();
                }
            }
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }


    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }
    public function actionPaquetes()
    {
        // obtener los paquetes y mandarlos a la vista
        $paquetes = Paquetes::find()
            ->where('eliminado = 0' )
            ->all();

        return $this->render('paquetes', ['paquetes' =>$paquetes] );
    }
    public function actionPruebapack()
    {
        return $this->render('pruebapack');
    }
    // public function actionLogin2()
    // {
    //     return $this->renderPartial('login');
    // }

}
