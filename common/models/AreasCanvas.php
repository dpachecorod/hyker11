<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "areas_canvas".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $pregunta_fija
 * @property string $explicacion
 * @property integer $eliminado
 */
class AreasCanvas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'areas_canvas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'pregunta_fija', 'explicacion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'pregunta_fija' => 'Pregunta fija',
            'explicacion' => 'Explicacion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerRespuestas(){
        $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND id_area = '.$this->id.' AND eliminado = 0')->all();
        //$respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerRespuestasGeneral(){
        $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerRespuestasGeneralSelec(){
        $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND seleccionada = 1 AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerPreguntas(){
        $preguntas = PreguntasCanvas::find()->where('id_area = '.$this->id.' AND eliminado = 0')->all();
        return $preguntas;
    }
}
