<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tipos_usuarios".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $descripcion
 * @property integer $eliminado
 */
class TiposUsuarios extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tipos_usuarios';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fecha' => 'Fecha',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerRelacionPermisos(){
        $total_funciones = Funciones::find()->where('eliminado = 0')->count();
        $total_permisos = Permisos::find()->where('id_tipo_usuario = '.$this->id.' AND eliminado = 0')->count();
        return $total_permisos.'/'.$total_funciones;
    }
}