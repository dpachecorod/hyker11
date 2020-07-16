<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "servicios".
 *
 * @property integer $id
 * @property string $nombre
 * @property integer $eliminado
 */
class Servicios extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'servicios';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'icono', 'previa', 'contenido'], 'string'],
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
            'icono' => 'Icono',
            'previa' => 'Previa',
            'contenido' => 'contenido',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerPreviaResumida($cantidad)
    {
        if(strlen($this->previa) < $cantidad){
            return $this->previa;
        }else{
            return substr($this->previa, 0, $cantidad).'...';            
        }
    }
}