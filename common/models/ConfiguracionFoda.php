<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "configuracion_foda".
 *
 * @property integer $id
 * @property integer $id_tipo_empresa
 * @property integer $min_f
 * @property integer $max_f
 * @property integer $min_d
 * @property integer $max_d
 * @property integer $eliminado
 */
class ConfiguracionFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'configuracion_foda';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {        
        return [
            [['id', 'id_tipo_empresa', 'min_f', 'max_f', 'min_d', 'max_d', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id',
            'id_tipo_empresa' => 'Id tipo empresa',
            'min_f' => 'Min fortaleza',
            'max_f' => 'Max fortaleza',
            'min_d' => 'Min debilidad',
            'max_d' => 'Max debilidad',
            'eliminado' => 'Eliminado',
        ];
    }
}