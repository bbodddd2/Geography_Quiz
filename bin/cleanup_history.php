<?php

require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;

echo "Очистка истории викторин\n";
echo "-------------------------\n";

$days = $argv[1] ?? readline('Удалить записи старше (дней): ');
$days = (int) $days;

if ($days <= 0) {
    echo "Ошибка: укажите положительное число дней\n";
    echo "Пример: php bin/cleanup_history.php 30\n";
    exit(1);
}

$pdo = Connection::get();

// Подсчёт записей
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS cnt
    FROM quiz_sessions
    WHERE finished_at IS NOT NULL
    AND finished_at < NOW() - (:days * INTERVAL '1 DAY')
");
$stmt->execute([':days' => $days]);
$count = (int) $stmt->fetchColumn();  // без имени колонки

if ($count === 0) {
    echo "Нет записей старше $days дней\n";
    exit(0);
}

echo "Найдено сессий для удаления: $count\n";

$confirm = readline('Удалить? (y/n): ');
if (strtolower($confirm) !== 'y') {
    echo "Отменено\n";
    exit(0);
}

$pdo->beginTransaction();

try {
    // Удаляем ответы
    $stmt = $pdo->prepare("
        DELETE FROM quiz_session_answers
        WHERE session_id IN (
            SELECT id FROM quiz_sessions
            WHERE finished_at IS NOT NULL
            AND finished_at < NOW() - (:days * INTERVAL '1 DAY')
        )
    ");
    $stmt->execute([':days' => $days]);


    $stmt = $pdo->prepare("
        DELETE FROM quiz_sessions
        WHERE finished_at IS NOT NULL
        AND finished_at < NOW() - (:days * INTERVAL '1 DAY')
    ");
    $stmt->execute([':days' => $days]);

    $pdo->commit();
    echo "Удалено $count записей\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Ошибка: " . $e->getMessage() . "\n";
    exit(1);
}