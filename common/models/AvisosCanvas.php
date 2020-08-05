<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "avisos_canvas".
 *
 * @property integer $id
 * @property integer $id_area
 * @property integer $id_diagnostico
 * @property integer $ocultar
 * @property integer $eliminado
 */
class AvisosCanvas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'avisos_canvas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_area', 'id_diagnostico', 'ocultar', 'eliminado'], 'integer'],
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
            'ocultar' => 'Ocultar aviso',
            'eliminado' => 'Eliminado',
        ];
    }
}