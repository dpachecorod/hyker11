<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'timeZone' => 'America/Mexico_City',
    'language' => 'es-MX',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
    ],
    'urlManager' => [
        'rules' => [
            ['pattern' => 'sitemap', 'route' => 'frontend/web/index', 'suffix' => '.xml'],
        ],
    ],
    'modules' => [
        'sitemap' => [
            'class' => 'himiklab\sitemap\Sitemap',
            'urls' => [
                [
                    'loc' => '/site/tema?id=12',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/tema?id=10',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/tema?id=11',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/servicio?id=4',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/servicio?id=3',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/servicio?id=2',
                    'priority' => 0.8,
                ],
                [
                    'loc' => '/site/servicio?id=1',
                    'priority' => 0.8,
                ],
            ],
        ],
        'enableGzip' => true, // default is false
        'cacheExpire' => 1, // 1 second. Default is 24 hours
        'robotsTxt' => [
            'class' => 'execut\robotsTxt\Module',
            'components' => [
                'generator' => [
                    'class' => \execut\robotsTxt\Generator::class,
                    'host' => 'hiker11.com',
                    'sitemap' => 'sitemap.xml',
                ],
                'userAgent' => [
                    '*' => [
                        'Disallow' => [
                            'noIndexedHtmlFile.html',
                            [
                                'notIndexedModule/noIndexedController/noIndexedAction',
                                'noIndexedActionParam' => 'noIndexedActionParamValue',
                            ],
                        ],
                        'Allow' => [
                            //..
                        ],
                    ],
                    'BingBot' => [
                        'Sitemap' => '/sitemapSpecialForBing.xml',
                        'Disallow' => [
                            //..
                        ],
                        'Allow' => [
                            //..
                        ],
                    ],
                ],
            ],
        ],
    ],
];
