<?php

require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;

try {
    $pdo = Connection::get();
    echo "Подключение успешно!\n";
} catch (\Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}