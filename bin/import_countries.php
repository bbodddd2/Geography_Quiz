<?php

require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;
use App\Models\ApiSyncLog;
use App\Services\CountryImporter;

$force = in_array('--force', $argv, true);

$pdo = Connection::get();

if (!$force && ApiSyncLog::isDataFresh($pdo)) {
    echo "Данные актуальны (обновлялись менее 24 часов назад). Пропускаем импорт.\n";
    echo "Используйте флаг --force для принудительного обновления.\n";
    exit(0);
}

echo "Начинаем импорт стран из restcountries.com...\n";

$syncId = ApiSyncLog::start($pdo);
$importer = new CountryImporter($_ENV['RESTCOUNTRIES_API_KEY']);

try {
    $count = $importer->import($pdo);
    ApiSyncLog::finishSuccess($pdo, $syncId, $count);
    echo "Готово! Импортировано/обновлено стран: $count\n";
} catch (\Throwable $e) {
    ApiSyncLog::finishFailed($pdo, $syncId, $e->getMessage());
    echo "Ошибка импорта: " . $e->getMessage() . "\n";
    exit(1);
}