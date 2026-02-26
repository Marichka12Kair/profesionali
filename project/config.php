<?php
// Настройки подключения к базе данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'production_system');
define('DB_USER', 'root');
define('DB_PASSWORD', '');

// Параметры базы данных
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Установка глобального объекта PDO
global $pdo;
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Дополнительные настройки
define('DEBUG', true); // Режим отладки
define('APP_ROOT', dirname(__DIR__)); // Корень приложения
define('LOGS_DIR', APP_ROOT . '/logs'); // Папка с логами
define('PUBLIC_DIR', APP_ROOT . '/public'); // Папка с публичными ресурсами