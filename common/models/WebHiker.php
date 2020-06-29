<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "web_hiker".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $titulo
 * @property string $descripcion
 * @property integer $eliminado
 */
class WebHiker extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'web_hiker';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'titulo', 'descripcion'], 'string'],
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
            'titulo' => 'Titulo',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function enviarRegistroCorreo($variables)
    {
        $email = Yii::$app->mailer->compose('registro', [
            'nombre' => $variables['nombre'],
            'correo' => $variables['correo'],
            'empresa' => $variables['empresa'],
            'giro' => $variables['giro'],
            'movil' => $variables['movil'],
            'mensaje' => $variables['mensaje'],
        ])
        ->setTo('planeacion@hiker11.com')
        ->setFrom([Yii::$app->params['adminEmail'] => "Hiker11"])
        ->setSubject('Bienvenido');

        $email->send();
    }
}