<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=pedago01c.univ-avignon.fr;dbname=etd',
    'username' => 'uapv2100334',
    'password' => 'D3MHnt',
    'charset' => 'utf8',
    'schemaMap' => [
        'pgsql'=> [
            'class'=>'yii\db\pgsql\Schema',
            'defaultSchema' => 'fredouil' // Nom du schéma
        ]
    ],
];
