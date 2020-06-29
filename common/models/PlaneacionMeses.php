<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "planeacion_meses".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $ano
 * @property integer $mes
 * @property integer $eliminado
 */
class PlaneacionMeses extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'planeacion_meses';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'ano', 'mes', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'Id planeacion',
            'ano' => 'Ano',
            'mes' => 'Mes',
            'eliminado' => 'Eliminado',
        ];
    }
}