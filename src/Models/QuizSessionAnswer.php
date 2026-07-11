<?php

namespace App\Models;

use PDO;

class QuizSessionAnswer
{

    public static function create(PDO $pdo, int $sessionId, int $questionId, string $userAnswer, bool $isCorrect): int
    {
        $sql = "
            INSERT INTO quiz_session_answers 
                (session_id, question_id, user_answer, is_correct, answered_at)
            VALUES 
                (:session_id, :question_id, :user_answer, :is_correct, NOW())
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'session_id' => $sessionId,
            'question_id' => $questionId,
            'user_answer' => $userAnswer,
            'is_correct' => $isCorrect ? 'TRUE' : 'FALSE'
        ]);
        return (int) $pdo->lastInsertId();
    }


    public static function exists(PDO $pdo, int $sessionId, int $questionId): bool
    {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM quiz_session_answers 
            WHERE session_id = :session_id AND question_id = :question_id
        ");
        $stmt->execute([
            'session_id' => $sessionId,
            'question_id' => $questionId
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }


    public static function findBySession(PDO $pdo, int $sessionId): array
    {
        $stmt = $pdo->prepare("
            SELECT qsa.*, q.game_type, q.prompt_data, q.correct_answer
            FROM quiz_session_answers qsa
            JOIN questions q ON qsa.question_id = q.id
            WHERE qsa.session_id = :session_id
            ORDER BY qsa.answered_at ASC
        ");
        $stmt->execute(['session_id' => $sessionId]);
        return $stmt->fetchAll();
    }
}