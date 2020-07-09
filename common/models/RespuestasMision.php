<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_mision".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property string $pregunta_1
 * @property string $pregunta_2
 * @property string $pregunta_3
 * @property string $pregunta_4
 * @property string $mision
 * @property integer $eliminado
 */
class RespuestasMision extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_mision';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'eliminado'], 'integer'],
            [['pregunta_1', 'pregunta_2', 'pregunta_3', 'pregunta_4', 'mision'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id',
            'id_planeacion' => 'Id planeacion',
            'pregunta_1' => 'Pregunta 1',
            'pregunta_2' => 'Pregunta 2',
            'pregunta_3' => 'Pregunta 3',
            'pregunta_4' => 'Pregunta 4',
            'mision' => 'Mision',
            'eliminado' => 'Eliminado',
        ];
    }

    public function estaRespondido(){
        $mision = RespuestasMision::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();

        if($mision){
            if($mision->pregunta_1 != '' && $mision->pregunta_2 != '' && $mision->pregunta_3 != '' && $mision->pregunta_4 != '' && str_replace(' ', '', $mision->mision) != ''){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}