<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "funciones".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $descripcion
 * @property integer $eliminado
 */
class Funciones extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'funciones';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_padre', 'tipo', 'eliminado'], 'integer'],
            [['nombre', 'controlador', 'accion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_padre' => 'ID Padre',
            'tipo' => 'Tipo',
            'nombre' => 'Nombre',
            'controlador' => 'Controlador',
            'accion' => 'Accion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function agregadoPermisos($id_tipo_usuario){
        $permiso = Permisos::find()->where('id_funcion = '.$this->id.' AND id_tipo_usuario = '.$id_tipo_usuario.' AND eliminado = 0')->one();
        if($permiso){
            return true;
        }else{
            return false;
        }
    }
}