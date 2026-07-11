<?php

require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;

$pdo = Connection::get();

echo "=== Проверка моделей ===\n\n";

$models = [
    'App\Models\User' => 'User',
    'App\Models\QuizSession' => 'QuizSession',
    'App\Models\QuizSessionAnswer' => 'QuizSessionAnswer'
];

foreach ($models as $class => $name) {
    if (class_exists($class)) {
        echo " $name - загружен\n";
    } else {
        echo " $name - НЕ загружен\n";
    }
}