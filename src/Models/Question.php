<?php

namespace App\Models;

use PDO;

class Question
{

    public static function create(PDO $pdo, array $data): int
    {
        $sql = "
            INSERT INTO questions 
                (game_type, country_id, correct_answer, options, prompt_data)
            VALUES 
                (:game_type, :country_id, :correct_answer, :options, :prompt_data)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'game_type' => $data['game_type'],
            'country_id' => $data['country_id'],
            'correct_answer' => $data['correct_answer'],
            'options' => json_encode($data['options']),
            'prompt_data' => isset($data['prompt_data']) ? json_encode($data['prompt_data']) : null,
        ]);
        return (int) $pdo->lastInsertId();
    }


    public static function exists(PDO $pdo, string $gameType, int $countryId): bool
    {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM questions 
            WHERE game_type = :game_type AND country_id = :country_id
        ");
        $stmt->execute([
            'game_type' => $gameType,
            'country_id' => $countryId
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }


    public static function countByType(PDO $pdo, string $gameType): int
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE game_type = :game_type");
        $stmt->execute(['game_type' => $gameType]);
        return (int) $stmt->fetchColumn();
    }


    public static function clearByType(PDO $pdo, string $gameType): void
    {
        $stmt = $pdo->prepare("DELETE FROM questions WHERE game_type = :game_type");
        $stmt->execute(['game_type' => $gameType]);
    }


    public static function getQuestionsForGame(PDO $pdo, string $gameType, int $limit = 10, ?string $region = null): array
    {
        $sql = "
            SELECT q.*, c.name_common as country_name, c.region 
            FROM questions q
            JOIN countries c ON q.country_id = c.id
            WHERE q.game_type = :game_type
        ";
        $params = ['game_type' => $gameType];

        if ($region) {
            $sql .= " AND c.region = :region";
            $params['region'] = $region;
        }

        $sql .= " ORDER BY RANDOM() LIMIT :limit";
        $params['limit'] = $limit;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }


    public static function getQuestionsForGameUnique(
        PDO $pdo,
        string $gameType,
        int $sessionId,
        int $limit = 10,
        ?string $region = null
    ): array {
        $sql = "
            SELECT q.*, c.name_common as country_name, c.region 
            FROM questions q
            JOIN countries c ON q.country_id = c.id
            WHERE q.game_type = :game_type
              AND q.id NOT IN (
                  SELECT question_id 
                  FROM quiz_session_answers 
                  WHERE session_id = :session_id
              )
        ";
        $params = [
            'game_type' => $gameType,
            'session_id' => $sessionId
        ];

        if ($region) {
            $sql .= " AND c.region = :region";
            $params['region'] = $region;
        }

        $sql .= " ORDER BY RANDOM() LIMIT :limit";
        $params['limit'] = $limit;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public static function count(PDO $pdo): int
    {
        return (int) $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
    }
}