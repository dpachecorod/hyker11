<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
		'assetManager' => [
	        'bundles' => [
	            /*'yii\web\JqueryAsset' => [
					'sourcePath' => null,
                    'basePath' => '@webroot',
                    'baseUrl' => '@web',
                    'js' => [
                        'https://code.jquery.com/jquery-3.3.1.min.js',
                    ]
	            ],*/
	            'yii\bootstrap\BootstrapAsset' => [
					'sourcePath' => null,
                    'basePath' => '@webroot',
                    'baseUrl' => '@web',
					/*'css' => [
		                'bootstrap.css' => 'https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'
		            ],
					'js' => [
						'bootstrap.js' => 'https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js',
						'popper.js' => 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js'
					]*/
	            ],
	        ],
	    ],
		'request' => [
		    'baseUrl' => '',
			'csrfParam' => '_csrf-frontend',
		],
		'urlManager' => [
		    'enablePrettyUrl' => true,
		    'showScriptName' => false,
		    'rules' => [
		        '' => 'site/index',
		        '<controller:\w+>/<action:\w+>/' => '<controller>/<action>',
            //hiker11.com/images/resultados_iniciativas/616/archivos/RXd6RQ[eq][eq].txt
            // 'images/<data:\w>' => '<data>'
		    ],
		],
        'user' => [
            'identityClass' => 'common\models\UsuariosClientes',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'class' => 'yii\web\Session',
            'name' => 'advanced-frontend',
            'timeout' => 7200,
            'useCookies' => true,
            'savePath' => dirname(__DIR__).'/sessions',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            //'viewPath' => '@common/mail',
            'useFileTransport' => false,// antes era true
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.zoho.com',
                'username' => 'planeacion@hiker11.com',
                'password' => 'J6nb63*\\',
                'port' => '587',
                'encryption' => 'tls',
            ],
        ],
		// 'urlManager' => [
        //     'enablePrettyUrl' => true,
        //     'showScriptName' => false,
        //     'rules' => [
        //         '' => 'site/index',
        //         '<controller:\w+>/<action:\w+>/' => '<controller>/<action>',
        //     ],
        // ],
    ],
    'params' => $params,
];
