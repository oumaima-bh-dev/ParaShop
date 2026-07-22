<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/Helpers.php';
require __DIR__ . '/core/Auth.php';
require __DIR__ . '/core/Jwt.php';
require __DIR__ . '/core/View.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/ClientController.php';
require __DIR__ . '/controllers/AdminController.php';
require __DIR__ . '/controllers/ApiController.php';

session_name('parapharmacie_stage');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
date_default_timezone_set(APP_TIMEZONE);
