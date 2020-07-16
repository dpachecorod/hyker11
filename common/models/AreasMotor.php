<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "areas_motor".
 *
 * @property integer $id
 * @property string $nombre
 * @property integer $eliminado
 */
class AreasMotor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'areas_motor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre'], 'string'],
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
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerTotalIndicadores(){
        $total = IndicadoresMotor::find()->where('id_area = '.$this->id.' AND eliminado = 0')->count();
        return $total;
    }

    public function estaChecada(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $respuesta = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = '.$this->id.' AND eliminado = 0')->one();
        return $respuesta;
    }
}