<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "valores".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property string $valor
 * @property string $definicion
 * @property string $clientes
 * @property string $proveedores
 * @property string $colaboradores
 * @property integer $eliminado
 */

class Valores extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'valores';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'eliminado'], 'integer'],
            [['valor', 'definicion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'ID planeacion',
            'valor' => 'Valor',
            'definicion' => 'Definicion',
            'eliminado' => 'Eliminado',
        ];
    }
}
