<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "objetivos_permitidos".
 *
 * @property integer $id
 * @property integer $micro_n
 * @property integer $peque_n
 * @property integer $media_n
 * @property integer $micro_t
 * @property integer $peque_t
 * @property integer $media_t
 * @property integer $eliminado
 */
class ObjetivosPermitidos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'objetivos_permitidos';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'micro_n', 'peque_n', 'media_n', 'micro_t', 'peque_t', 'media_t', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'micro_n' => 'Micro n',
            'peque_n' => 'Peque n',
            'media_n' => 'Media n',
            'micro_t' => 'Micro t',
            'peque_t' => 'Peque t',
            'media_t' => 'Media t',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerExistentes(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        switch ($cliente->obtenerIdTipoEmpresa()) {
            case '1':
                return $this->micro_t;
                break;

            case '2':
                return $this->peque_t;
                break;

            case '3':
                return $this->media_t;
                break;
        }
    }

    public function obtenerNuevos(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        switch ($cliente->obtenerIdTipoEmpresa()) {
            case '1':
                return $this->micro_n;
                break;

            case '2':
                return $this->peque_n;
                break;

            case '3':
                return $this->media_n;
                break;
        }
    }
}