<?php

return [
    'class' => yii\db\Connection::class,
    'dsn' => 'pgsql:host=postgres;port=5432;dbname=yii-db',
    'username' => 'root',
    'password' => '123456',
    'charset' => 'utf8',
    'schemaMap' => [
        'pgsql'=> [
            'class'=>'yii\db\pgsql\Schema',
            'defaultSchema' => 'public' //specify your schema here
        ]
    ],

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
