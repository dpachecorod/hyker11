<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "parametros_foda".
 *
 * @property integer $id
 * @property integer $min_riesgo
 * @property integer $eliminado
 */
class ParametrosFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'parametros_foda';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'min_riesgo', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'min_riesgo' => 'Minimo de riesgo',
            'eliminado' => 'Eliminado',
        ];
    }
}