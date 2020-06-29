<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "resultados_iniciativas".
 *
 * @property integer $id
 * @property integer $id_iniciativa
 * @property integer $id_responsable
 * @property string $nombre
 * @property string $fecha
 * @property integer $resultado
 * @property integer $eliminado
 */
class ResultadosIniciativas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'resultados_iniciativas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_iniciativa', 'id_responsable', 'resultado', 'eliminado'], 'integer'],
            [['nombre', 'fecha', 'observacion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_iniciativa' => 'Id iniciativa',
            'id_responsable' => 'Id responsable',
            'nombre' => 'Nombre',
            'fecha' => 'Fecha',
            'resultado' => 'Resultado',
            'observacion' => 'Observacion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerSemana(/*$fecha_inicio*/){
        /*$fecha_inicio_seg = strtotime($fecha_inicio.' 00:00:00');
        $fecha_fin_seg = strtotime($this->fecha.' 23:59:59');

        $diferencia_segundos = $fecha_fin_seg - $fecha_inicio_seg;

        $total_semanas = ceil($diferencia_segundos / (60 * 60 * 24 * 7));

        return $total_semanas;*/
        $fecha_para_semana = strtotime($this->fecha.' 00:00:00');
        return gmdate('W-Y', $fecha_para_semana);
    }

    public function obtenerDisponibilidadSemana(){
        $fecha_para_semana = strtotime($this->fecha.' 00:00:00');
        $num_semana = gmdate('W', $fecha_para_semana);
        $num_ano = gmdate('Y', $fecha_para_semana);

        if($num_ano >= date('Y')){
            if($num_ano > date('Y')){
                return true;
            }else{
                if($num_semana >= date('W')){
                    return true;
                }else{
                    return false;
                }
            }
        }else{
            return false;
        }
    }

    public function obtenerResponsable(){
        $usuario = UsuariosClientes::findOne($this->id_responsable);
        if($usuario)
            return $usuario->nombre.' '.$usuario->apellido;
        else
            return '';
    }

    public function getHash($name)
    {
      // Store the cipher method
      $ciphering = "AES-128-CTR";

      // Use OpenSSl Encryption method
      $iv_length = openssl_cipher_iv_length($ciphering);
      $options = 0;

      // Non-NULL Initialization Vector for encryption
      $encryption_iv = '1234561789101121';

      // Store the encryption key
      $encryption_key = "LoloSeLaCome";

      // Use openssl_encrypt() function to encrypt the data
      $encryption = openssl_encrypt($name, $ciphering,
                $encryption_key, $options, $encryption_iv);
      $encryption = base64_encode($encryption);
      //replace equal signs with char that hopefully won't show up
      $encryption = str_replace('=', '[eq]', $encryption);
      $encryption = str_replace('/', '[sl]', $encryption);
      $encryption = str_replace('.', '[po]', $encryption);

      return $encryption;
        // return md5($name);
    }

    protected function decrypt($name){
      // Store the cipher method
      $ciphering = "AES-128-CTR";
      $options = 0;

      // Non-NULL Initialization Vector for decryption
      $decryption_iv = '1234561789101121';

      // Store the decryption key
      $decryption_key = "LoloSeLaCome";

      $name = str_replace('[eq]', '=', $name);

      $name = str_replace('[sl]', '/', $name);

      $name = str_replace('[po]', '.', $name);

      // Use openssl_decrypt() function to decrypt the data
      $decryption=openssl_decrypt (base64_decode($name), $ciphering,
              $decryption_key, $options, $decryption_iv);

        return $decryption;
    }

    public function createDir(){
        if (!file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/'))) {
            mkdir(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id), 0755);
        }

        if (!file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'))) {
            mkdir(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos'), 0755);
        }
    }

    public function deleteFile($filename)
    {
        $files = $this->getExistingFiles();
        $bandera = false;

        foreach ($files as $key => $value) {
          if ($value == $filename) {
            if (unlink($this->getPath($filename))) {
              return true;
            } else {
              return false;
            }
          }
        }

        return $bandera;
    }

    public function getUrl($filename)
    {
        $extension = explode('.', $filename);
        if(file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$this->getHash($extension[0]).'.'.$extension[1]))){
            return Yii::getAlias('@web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$this->getHash($extension[0]).'.'.$extension[1]);
        } else {
          return false;
        }
    }

    public function getUrl2($filename)
    {
        $extension = explode('.', $filename);
        if(file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$filename))){
            return Yii::getAlias('@web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$filename);
        } else {
          return false;
        }
    }

    public function getPath($filename)
    {
        $extension = explode('.', $filename);
        if(file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$this->getHash($extension[0]).'.'.$extension[1]))){
            return Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$this->getHash($extension[0]).'.'.$extension[1]);
        }else{
            return Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$this->getHash($extension[0]).'.'.$extension[1]);
        }
    }

    public function getPath2($filename)
    {
        $extension = explode('.', $filename);
        if(file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$filename))){
            return Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$filename);
        }else{
            return Yii::getAlias(Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos/'.$filename);
        }
    }

    public function getExistingFiles() {
      $this->createDir();
      $directorio = Yii::$app->basePath.'/web/images/resultados_iniciativas/'.$this->id.'/archivos';

      if ($directorio) {
        $ficheros  = array_diff(scandir($directorio), array('..', '.'));
        $ficheros2 = array();

        foreach ($ficheros as $fich) {
          $fich = explode('.', $fich);
          $newVal = $this->decrypt($fich[0]);
          array_push($ficheros2, $newVal.'.'.$fich[1]);
        }

        return $ficheros2;
      }
    }
}
