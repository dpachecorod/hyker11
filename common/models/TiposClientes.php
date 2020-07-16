<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tipos_clientes".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $descripcion
 * @property integer $eliminado
 */
class TiposClientes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tipos_clientes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fecha' => 'Fecha',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }
}