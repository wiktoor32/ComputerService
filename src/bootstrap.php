<?php

declare(strict_types=1);

require __DIR__ . '/config/env.php';
load_env(dirname(__DIR__) . '/.env');

require __DIR__ . '/consts.php';
require __DIR__ . '/config/AppConfig.php';
require __DIR__ . '/config/DatabaseConfig.php';
require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/db/Connection.php';
require __DIR__ . '/helpers.php';
