<?php
namespace app\commands;
use Yii;

use yii\console\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use \DateTime;

use common\models\SeccionesHiker;
use common\models\RespuestasMision;
use common\models\RespuestasVision;
use common\models\RespuestasAreasMotor;
use common\models\RespuestasFoda;
use common\models\Competencias;
use common\models\AreasCanvasFuturo;
use common\models\AreasCanvas;
use common\models\PerspectivasAnalisis;
use common\models\PerspectivasTipoEmpresa;
use common\models\RespuestasObjetivosFoda;
use common\models\RespuestasObjetivosCompetencias;
use common\models\RespuestasObjetivosCanvas;
use common\models\RespuestasObjetivos;
use common\models\ObjetivosPermitidos;
use common\models\RelacionesObjetivos;
use common\models\UsuariosClientes;
use common\models\PlaneacionMeses;
use common\models\Planeaciones;
use common\models\ConfiguracionMeses;
use common\models\Iniciativas;
use common\models\ResultadosIniciativas;
use common\models\ObjetivosPlaneacionMeses;
use common\models\InstruccionesSeguimiento;
use common\components\Validaciones;
use db\Query;


class ConsolaController extends Controller
{
	public function actionIndex(){
        	echo "Hola";
    	}
}
