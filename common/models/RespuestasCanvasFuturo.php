<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_canvas_futuro".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_area
 * @property string $respuesta
 * @property integer $eliminado
 */
class RespuestasCanvasFuturo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_canvas_futuro';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_area', 'eliminado', 'seleccionada'], 'integer'],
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
            'id_area' => 'ID área',
            'respuesta' => 'Respuesta',
            'eliminado' => 'Eliminado',
            'seleccionada' => 'Seleccionada'
        ];
    }

    public function seleccionadaObjetivos(){
        $existe = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_respuesta_canvas_futuro = '.$this->id.' AND eliminado = 0')->one();
        return $existe;
    }
}
