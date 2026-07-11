<?php

namespace App\Models;

use PDO;

class ApiSyncLog
{
    public static function start(PDO $pdo): int
    {
        $stmt = $pdo->prepare("
            INSERT INTO api_sync_log (started_at, status)
            VALUES (NOW(), 'running')
            RETURNING id
        ");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function finishSuccess(PDO $pdo, int $id, int $countriesCount): void
    {
        $stmt = $pdo->prepare("
            UPDATE api_sync_log
            SET status = 'success', finished_at = NOW(), countries_count = :count
            WHERE id = :id
        ");
        $stmt->execute(['count' => $countriesCount, 'id' => $id]);
    }

    public static function finishFailed(PDO $pdo, int $id, string $errorMessage): void
    {
        $stmt = $pdo->prepare("
            UPDATE api_sync_log
            SET status = 'failed', finished_at = NOW(), error_message = :error
            WHERE id = :id
        ");
        $stmt->execute(['error' => $errorMessage, 'id' => $id]);
    }

    public static function isDataFresh(PDO $pdo, int $hours = 24): bool
    {
        $stmt = $pdo->prepare("
            SELECT finished_at FROM api_sync_log
            WHERE status = 'success'
            ORDER BY finished_at DESC
            LIMIT 1
        ");
        $stmt->execute();
        $lastSync = $stmt->fetchColumn();

        if (!$lastSync) {
            return false;
        }

        $lastSyncTime = new \DateTime($lastSync);
        $now = new \DateTime();
        $diffHours = ($now->getTimestamp() - $lastSyncTime->getTimestamp()) / 3600;

        return $diffHours < $hours;
    }

    public static function latest(PDO $pdo): ?array
    {
        $stmt = $pdo->query("SELECT * FROM api_sync_log ORDER BY started_at DESC LIMIT 1");
        $result = $stmt->fetch();
        return $result ?: null;
    }
}