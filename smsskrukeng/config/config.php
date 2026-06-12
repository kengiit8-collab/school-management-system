<?php

declare(strict_types=1);

$config = [
    'app_name' => getenv('SMSS_APP_NAME') ?: 'SMSS ครูเก่ง',
    'base_url' => getenv('SMSS_BASE_URL') ?: '/krukeng/smsskrukeng',
    'timezone' => getenv('SMSS_TIMEZONE') ?: 'Asia/Bangkok',
    'db' => [
        'host' => getenv('SMSS_DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('SMSS_DB_PORT') ?: 3306),
        'database' => getenv('SMSS_DB_DATABASE') ?: 'smsskrukeng',
        'username' => getenv('SMSS_DB_USERNAME') ?: '',
        'password' => getenv('SMSS_DB_PASSWORD') ?: '',
        'charset' => getenv('SMSS_DB_CHARSET') ?: 'utf8mb4',
    ],
];

$localConfigPath = __DIR__ . '/config.local.php';
if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $config = array_replace_recursive($config, $localConfig);
    }
}

return $config;
