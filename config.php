<?php
$config = [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'bgbh_keuangan',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
    'create_database' => true,
    'initial_admin_password' => null,
];

$privateConfigPath = __DIR__ . '/config.local.php';
if (is_file($privateConfigPath)) {
    $privateConfig = require $privateConfigPath;
    if (!is_array($privateConfig)) {
        throw new RuntimeException('includes/config.local.php harus mengembalikan array konfigurasi.');
    }
    $config = array_replace($config, $privateConfig);
}

return $config;
