<?php
namespace common\models;

use Yii;

use yii\base\Model;
use common\models\OpenPayManager;
use common\models\Clientes;
use common\models\Paquetes;

/**
 * Signup form
 */
class Suscripciones extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'suscripciones';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id_suscripcion', 'id_paquete', 'id_cliente'], 'integer'],
            [['id_openpay'], 'string']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id_suscripcion' => 'suscripcion',
            'id_paquete' => 'paquete',
            'id_cliente' => 'cliente'
        ];
    }
}   