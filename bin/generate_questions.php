<?php
require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;
use App\Services\QuestionGeneratorService;

echo "Генерация базы вопросов для викторин...\n";

$pdo = Connection::get();
$generator = new QuestionGeneratorService($pdo);


$countryCount = \App\Models\Country::count($pdo);
if ($countryCount === 0) {
    echo "Ошибка: база стран пуста. Сначала запустите импорт стран.\n";
    exit(1);
}


$clear = in_array('--clear', $argv, true);
if ($clear) {
    echo "Очищаем старые вопросы...\n";
    $generator->clearAll();
}

echo "Начинаем генерацию вопросов для {$countryCount} стран...\n";

try {
    $generated = $generator->generateAll();

    echo "\n Генерация завершена!\n";
    echo "Статистика сгенерированных вопросов:\n";
    echo "----------------------------------------\n";
    foreach ($generated as $type => $count) {
        echo sprintf("  %-20s: %d\n", $type, $count);
    }
    echo "----------------------------------------\n";

    $stats = $generator->getStats();
    echo "Всего вопросов в базе: " . array_sum($stats) . "\n";

} catch (\Throwable $e) {
    echo " Ошибка при генерации вопросов: " . $e->getMessage() . "\n";
    exit(1);
}