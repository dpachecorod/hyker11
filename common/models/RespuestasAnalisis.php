<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_analisis".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_seccion
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property integer $tipo
 * @property string $respuesta
 * @property integer $probabilidad
 * @property integer $impacto
 * @property integer $eliminado
 */
class RespuestasAnalisis extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_analisis';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['riesgo']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_seccion', 'id_area_canvas', 'id_perspectiva', 'tipo', 'probabilidad', 'impacto', 'eliminado', 'user_id', 'seleccionada'], 'integer'],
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
            'id_planeacion' => 'ID planeacion',
            'id_seccion' => 'ID seccion',
            'id_area_canvas' => 'ID area',
            'id_perspectiva' => 'ID perspectiva',
            'tipo' => 'Tipo',
            'respuesta' => 'Respuesta',
            'probabilidad' => 'Probabilidad',
            'impacto' => 'Impacto',
            'eliminado' => 'Eliminado',
            'user_id' => 'ID usuario',
            'seleccionada' => 'Seleccionada'
        ];
    }

    public function obtenerSeccion(){
        $seccion = SeccionesAnalisis::findOne($this->id_seccion);
        return $seccion;
    }

    public function obtenerCanvas(){
        $canvas = AreasCanvas::findOne($this->id_area_canvas);
        return $canvas;
    }

    public function obtenerPerspectiva(){
        $perspectiva = PerspectivasAnalisis::findOne($this->id_perspectiva);
        return $perspectiva;
    }
}
