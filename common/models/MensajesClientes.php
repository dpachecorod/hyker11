<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "mensajes_clientes".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $descripcion
 * @property integer $eliminado
 */
class MensajesClientes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mensajes_clientes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_remitente', 'id_destinatario', 'leido', 'eliminado'], 'integer'],
            [['mensaje', 'fecha'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_remitente' => 'Remitente',
            'id_destinatario' => 'Destinatario',
            'mensaje' => 'Mensaje',
            'leido' => 'Leido',
            'fecha' => 'Fecha',
            'eliminado' => 'Eliminado',
        ];
    }
}