<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_canvas".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_usuario
 * @property integer $id_area
 * @property string $respuesta
 * @property integer $seleccionada
 * @property integer $eliminado
 */
class RespuestasCanvas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_canvas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_usuario', 'id_area', 'seleccionada', 'eliminado'], 'integer'],
            [['respuesta'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'ID planeación',
            'id_usuario' => 'ID usuario',
            'id_area' => 'ID área',
            'respuesta' => 'Respuesta',
            'seleccionada' => 'Seleccionada',
            'eliminado' => 'Eliminado',
        ];
    }
}