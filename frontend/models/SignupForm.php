<?php
namespace frontend\models;
use Yii;
use yii\base\Model;
use common\models\UsuariosClientes;
use common\models\Clientes;
use common\models\Planeaciones;
use common\models\OpenPayManager;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $nombre;
    public $apellido;
    public $email;
    public $password;
    public $empresa;
    public $sector;
    public $ingresos;
    public $trabajadores;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\UsuariosClientes', 'message' => 'Este nombre de usuario no esta disponible'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['nombre', 'trim'],
            ['nombre', 'required'],
            ['nombre', 'string', 'min' => 2, 'max' => 255],

            ['empresa', 'trim'],
            ['empresa', 'required'],
            ['empresa', 'string', 'min' => 2, 'max' => 255],

            ['sector', 'trim'],
            ['sector', 'required'],

            ['trabajadores', 'trim'],
            ['trabajadores', 'required'],
            ['trabajadores', 'integer', 'min' => 0],

            ['apellido', 'trim'],
            ['apellido', 'required'],
            ['apellido', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\UsuariosClientes', 'message' => 'El email ingresado ya ha sido utilizado'],

            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     */
    public function signup()
    {
        if (!$this->validate()) {
           // return null;
        }
        $cliente = new Clientes();
        $cliente->nombre = $this->empresa;
        $cliente->trabajadores = $this->trabajadores;
        $cliente->id_sector = $this->sector;
        $cliente->id_tipo_empresa = 2;
        $cliente->fecha_registro = date('Y-m-d');
        $opManager = new OpenPayManager();
        $opManagerC = $opManager->createCustomer($cliente->nombre,$this->email);
        if(is_string($opManagerC)){return null;}
        $cliente->id_openpay = $opManagerC->id;

        if($cliente->save()){
            
            $planeacion = new Planeaciones();
            $planeacion->id_cliente = $cliente->id;
            $planeacion->descripcion = '';
            $planeacion->fecha = date('Y-m-d');
            $planeacion->fecha_inicio = date('Y-m').'-01';
            $mes_actual = strval(date("m"));
            if ($mes_actual == '01' || $mes_actual == '03' || $mes_actual == '05' || $mes_actual == '07' || $mes_actual == '08' || $mes_actual == '10' || $mes_actual == '12') {
                $planeacion->fecha_fin = date('Y-m').'-31';
            }
            if ($mes_actual == '02') {
                if (date("L") == 1) {
                $planeacion->fecha_fin = date('Y-m').'-29';
                } else {
                $planeacion->fecha_fin = date('Y-m').'-28';
                }
            }
            if ($mes_actual == '04' || $mes_actual == '06' || $mes_actual == '09' || $mes_actual == '11') {
                $planeacion->fecha_fin = date('Y-m').'-30';
            }

            $planeacion->save(false);
            
            try {
                $user = new UsuariosClientes();
                $user->id_cliente = $cliente->id;
                $user->username = $this->username;
                $user->email = $this->email;
                $user->nombre = $this->nombre;
                $user->id_tipo_cliente = 1;
                $user->setPassword($this->password);
                $user->generateAuthKey();
                if($user->save()){
                    Yii::$app->session['tipo'] = $user->id_tipo_cliente;
                    Yii::$app->session->setFlash('success', 'Sesión iniciada, bienvenido.');
                    return $user;
                }
            } catch (\yii\db\IntegrityException $e) {
                $cliente->delete();
            }
                
        }
        return null;


        
    }
}


