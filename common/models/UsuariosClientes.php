<?php
namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use common\models\Suscripciones;
use common\models\OpenPayManager;


/**
 * Clientes model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 */
class UsuariosClientes extends ActiveRecord implements IdentityInterface
{
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;
    public $suscripcion;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%usuarios_clientes}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_DELETED]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }
    

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    protected function getHash()
    {
        return md5($this->id);
    }

    public function getPath()
    {
        if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg'))){
            return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.png'))){
                return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg');
            }
        }
    }

    public function getUrl()
    {

        if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg'))){
            return Yii::getAlias('@web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.png'))){
                return Yii::getAlias('@web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias('@web/images/clientes/'.$this->id_cliente.'/perfil/'.$this->getHash().'.jpg');
            }
        }
    }

    public function createDir(){
      if (!file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/'))) {
          mkdir(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente), 0755);
      }

      if (!file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/perfil/'))) {
          mkdir(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id_cliente.'/perfil'), 0755);
      }
    }

    public function deleteImage()
    {
        unlink($this->getPath());
    }

    public function obtenerCliente()
    {
        $cliente = Clientes::findOne($this->id_cliente);
        return $cliente;
    }


    public function obtenerSuscripcion()
    {
        if($this->suscripcion == null){
            $cliente = $this->obtenerCliente();
            $suscripcion = Suscripciones::find()->where(['id_cliente' => $cliente->id])->one();
            if($suscripcion == null){
                return "No tiene suscripcion";
            }

            if($suscripcion->id_openpay == "FREE"){
                return ["status" => "free"];
            }
            $opManager = new OpenPayManager();
            $this->suscripcion = $opManager->getSubscription($cliente->id_openpay, $suscripcion->id_openpay);
        }
        return $this->suscripcion;
    }

    public function getLocalSuscription(){
        $cliente = $this->obtenerCliente();
        $suscripcion = Suscripciones::find()->where(['id_cliente' => $cliente->id])->one();
        if($suscripcion == null){
            return "No tiene suscripcion";
        }
        return $suscripcion;
    }

    public function suscripcionValida(){
        $sub = $this->obtenerSuscripcion();
        if(is_string($sub)) return false;
       $status = "";
       if (is_object($sub)){
           $status = $sub->status;
       }else if(isset($sub["status"])){
           $status = $sub["status"];
       }
       switch ($status) {
            case 'active':return true;
            case 'trial':return true;
            case 'past_due':return true;
            case 'free':return true;
            case 'unpaid':return false;
            case 'cancelled':return false;
            default:return false;
        }
    }

    public function obtenerTipoCliente()
    {
        $tipo_cliente = TiposClientes::findOne($this->id_tipo_cliente);
        return $tipo_cliente;
    }

    public function obtenerFechaRegistro()
    {
        $fecha = gmdate("Y-m-d", $this->created_at);
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha = explode('-', $fecha);
        return ltrim($fecha[2], '0').' de '.$meses[ltrim($fecha[1], 0)].' de '.$fecha[0];
    }

    public function obtenerPlaneacion()
    {
        $planeacion = Planeaciones::find()->where('id_cliente = '.$this->id_cliente.' AND eliminado = 0')->one();
        return $planeacion;
    }
}
