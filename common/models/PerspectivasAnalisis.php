<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "perspectivas_analisis".
 *
 * @property integer $id
 * @property string $nombre
 * @property integer $eliminado
 */
class PerspectivasAnalisis extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'perspectivas_analisis';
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

    public function obtenerNuevosObjetivos(){
        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_perspectiva = '.$this->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->all();
        return $objetivos;
    }

    public function obtenerObjetivos(){
        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_perspectiva = '.$this->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
        return $objetivos;
    }

    public function obtenerObjetivosOrdenados(){
        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_perspectiva = '.$this->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
        return $objetivos;
    }
}