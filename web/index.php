<?php

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../config/env.php';
loadEnv(__DIR__ . '/../config/.env');

use App\Core\App;
$app = new App();
$router = $app->router();

require_once __DIR__ . '/../routes/api.php';

$app->run($_SERVER['REQUEST_URI']);
