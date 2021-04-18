<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\helpers\Html;
use common\models\OpenPayManager;
use common\models\Clientes;
use common\models\Paquetes;
use common\models\Suscripciones;

/**
 * Signup form
 */
class AddCardForm extends Model
{
    public $titular;
    public $numero_tarjeta;
    public $mes_expiracion;
    public $ano_expiracion;
    public $codigo_seguridad;
    public $paquete_id;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['titular', 'trim'],
            ['titular', 'required'],
            ['titular', 'string', 'min' => 2, 'max' => 255],

            ['numero_tarjeta', 'trim'],
            ['numero_tarjeta', 'required'],
            ['numero_tarjeta', 'string', 'min' => 16, 'max' => 16],

            ['mes_expiracion', 'trim'],
            ['mes_expiracion', 'required'],
            ['mes_expiracion', 'string', 'min' => 2, 'max' => 2],

            ['ano_expiracion', 'trim'],
            ['ano_expiracion', 'required'],
            ['ano_expiracion', 'string', 'min' => 2, 'max' => 2],

            ['codigo_seguridad', 'trim'],
            ['codigo_seguridad', 'required'],
            ['codigo_seguridad', 'string', 'min' => 3, 'max' => 4],

            ['paquete_id', 'trim'],
            ['paquete_id', 'required'],
            ['paquete_id', 'integer'],
        ];
    }

    public function save(){
        $cliente = Clientes::findOne(Yii::$app->user->identity->id_cliente);
        $opManager = new OpenPayManager();
        $card = $opManager->addCard($cliente->id_openpay, $this->titular, $this->numero_tarjeta, $this->mes_expiracion,$this->ano_expiracion, $this->codigo_seguridad);
        if(!is_null($card) && $card !== "" && !is_string($card)){
            $paquete = Paquetes::findOne($this->paquete_id);
            $suscrip = $opManager->addSubscription($cliente->id_openpay, $paquete->openpay_id, $card->id);
            if(!is_null($suscrip->id)){
                $suscripN = Suscripciones::find()->where(['id_cliente' =>  Yii::$app->user->identity->id_cliente])->one();
                if(!$suscripN){
                    $suscripN = new Suscripciones();
                } 
                $suscripN->id_paquete = $this->paquete_id;
                $suscripN->id_cliente = Yii::$app->user->identity->id_cliente;
                $suscripN->id_openpay = $suscrip->id;
                $suscripN->save(false);
                return true;
            }
            return $suscrip;
        }else{
            return $card;
        }
    }

    public function getHiddenFormTokenField() {
        $token = Yii::$app->getSecurity()->generateRandomString();
        $token = str_replace('+', '.', base64_encode($token));
    
        Yii::$app->session->set("token-param", $token);;
        return Html::hiddenInput("token-param", $token);
    }
}