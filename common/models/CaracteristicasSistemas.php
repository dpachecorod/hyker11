<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "caracteristicas_sistemas".
 *
 * @property integer $id
 * @property string $nombre
 * @property integer $eliminado
 */
class CaracteristicasSistemas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'caracteristicas_sistemas';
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

    public function estaChecada($id_paquete){
        $caracteristica = PaquetesCaracteristicas::find()->where('id_paquete = '.$id_paquete.' AND id_caracteristica = '.$this->id.' AND eliminado = 0')->one();
        if($caracteristica){
            if($caracteristica->tipo == '1'){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}