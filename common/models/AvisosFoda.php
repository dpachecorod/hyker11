<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "avisos_foda".
 *
 * @property integer $id
 * @property integer $id_area
 * @property integer $id_diagnostico
 * @property integer $ocultar_1
 * @property integer $ocultar_2
 * @property integer $eliminado
 */
class AvisosFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'avisos_foda';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_area', 'id_diagnostico', 'ocultar_1', 'ocultar_2', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_area' => 'ID Area',
            'id_planeacion' => 'ID Planeacion',
            'ocultar' => 'Ocultar explicacion 1',
            'ocultar' => 'Ocultar explicacion 2',
            'eliminado' => 'Eliminado',
        ];
    }
}