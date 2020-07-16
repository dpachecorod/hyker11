<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "avisos_canvas_futuro".
 *
 * @property integer $id
 * @property integer $id_area
 * @property integer $id_diagnostico
 * @property integer $ocultar
 * @property integer $ocultar_elegir
 * @property integer $eliminado
 */
class AvisosCanvasFuturo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'avisos_canvas_futuro';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_area', 'id_diagnostico', 'ocultar', 'ocultar_elegir', 'eliminado'], 'integer'],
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
            'ocultar_elegir' => 'Ocultar aviso elegir',
            'eliminado' => 'Eliminado',
        ];
    }
}