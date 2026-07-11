<?php

namespace App\Models;

use PDO;

class QuizSession
{

    public static function create(PDO $pdo, int $userId, string $gameType, int $totalQuestions): int
    {
        $sql = "
            INSERT INTO quiz_sessions (user_id, game_type, total_questions, started_at)
            VALUES (:user_id, :game_type, :total_questions, NOW())
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'game_type' => $gameType,
            'total_questions' => $totalQuestions
        ]);
        return (int) $pdo->lastInsertId();
    }


    public static function finish(PDO $pdo, int $sessionId): void
    {
        $stmt = $pdo->prepare("
            UPDATE quiz_sessions 
            SET finished_at = NOW() 
            WHERE id = :id AND finished_at IS NULL
        ");
        $stmt->execute(['id' => $sessionId]);
    }


    public static function incrementCorrect(PDO $pdo, int $sessionId): void
    {
        $stmt = $pdo->prepare("
            UPDATE quiz_sessions 
            SET correct_count = correct_count + 1 
            WHERE id = :id
        ");
        $stmt->execute(['id' => $sessionId]);
    }


    public static function find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM quiz_sessions WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }


    public static function findByUser(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare("
            SELECT * FROM quiz_sessions 
            WHERE user_id = :user_id 
            ORDER BY started_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }


    public static function getUserStats(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare("
            SELECT 
                game_type,
                COUNT(*) as games_played,
                SUM(total_questions) as total_questions,
                SUM(correct_count) as total_correct,
                ROUND(AVG(correct_count::numeric / total_questions::numeric) * 100, 2) as avg_score
            FROM quiz_sessions
            WHERE user_id = :user_id AND finished_at IS NOT NULL
            GROUP BY game_type
            ORDER BY game_type
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}