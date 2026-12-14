<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

Flight::set('flight.views.path', $config['views_path']);
Flight::register('db', PDO::class, [
    $config['db_dsn'],
    $config['db_user'],
    $config['db_pass'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
    ],
]);

require __DIR__ . '/../app/config/routes.php';

Flight::start();