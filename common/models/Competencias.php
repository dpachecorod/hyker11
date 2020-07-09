<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "competencias".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $tipo
 * @property string $descripcion
 * @property integer $importancia
 * @property integer $cal_empresa
 * @property integer $cal_com_1
 * @property integer $cal_com_2
 * @property integer $cal_com_3
 * @property integer $eliminado
 */
class Competencias extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'competencias';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'tipo', 'importancia', 'cal_empresa', 'cal_com_1', 'cal_com_2', 'cal_com_3', 'eliminado'], 'integer'],
            [['descripcion'], 'string'],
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
            'tipo' => 'Tipo',
            'descripcion' => 'Descripcion',
            'importancia' => 'Importancia',
            'cal_empresa' => 'Cal empresa',
            'cal_com_1' => 'Cal com 1',
            'cal_com_2' => 'Cal com 2',
            'cal_com_3' => 'Cal com 3',
            'eliminado' => 'Eliminado',
        ];
    }

    public function seleccionadaObjetivos()
    {
        $existe = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_competencia = '.$this->id.' AND eliminado = 0')->one();
        if($existe)
            return true;
        else
            return false;
    }

    public function obtenerIdAreaCanvas()
    {
        $respuesta = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_competencia = '.$this->id.' AND eliminado = 0')->one();
        if($respuesta)
            return $respuesta->id_area_canvas;
        else
            return '0';
        
    }

    public function obtenerIdPerspectiva()
    {
        $respuesta = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_competencia = '.$this->id.' AND eliminado = 0')->one();
        if($respuesta)
            return $respuesta->id_perspectiva;
        else
            return '0';
        
    }
}