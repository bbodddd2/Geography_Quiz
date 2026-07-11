<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuizSession;
use App\Models\QuizSessionAnswer;
use PDO;

class GameService
{
    private PDO $pdo;
    private int $userId;


    public const GAME_TYPES = [
        'flag_to_country' => 'Угадай страну по флагу',
        'country_to_flag' => 'Угадай флаг страны',
        'country_to_capital' => 'Назови столицу',
        'capital_to_country' => 'Назови страну по столице',
        'random_fact' => 'Угадай по факту'
    ];

    public function __construct(PDO $pdo, int $userId)
    {
        $this->pdo = $pdo;
        $this->userId = $userId;
    }


    public function startGame(string $gameType, int $questionCount = 10, ?string $region = null): array
    {

        $totalQuestions = Question::countByType($this->pdo, $gameType);
        if ($totalQuestions === 0) {
            throw new \Exception("Нет вопросов типа: $gameType");
        }


        $questions = Question::getQuestionsForGame($this->pdo, $gameType, $questionCount, $region);

        if (empty($questions)) {
            throw new \Exception("Не удалось получить вопросы");
        }


        $sessionId = QuizSession::create($this->pdo, $this->userId, $gameType, count($questions));


        $_SESSION['game'] = [
            'session_id' => $sessionId,
            'questions' => $questions,
            'current_index' => 0,
            'game_type' => $gameType,
            'region' => $region
        ];

        return [
            'session_id' => $sessionId,
            'total_questions' => count($questions),
            'game_type' => $gameType,
            'game_type_label' => self::GAME_TYPES[$gameType] ?? $gameType,
            'questions' => $questions
        ];
    }


    public function getCurrentQuestion(): ?array
    {
        if (!$this->hasActiveGame()) {
            return null;
        }

        $game = $_SESSION['game'];
        $index = $game['current_index'];

        if ($index >= count($game['questions'])) {
            return null;
        }

        return $game['questions'][$index];
    }


    public function checkAnswer(string $userAnswer): array
    {
        if (!$this->hasActiveGame()) {
            throw new \Exception('Нет активной игры');
        }

        $game = $_SESSION['game'];
        $question = $this->getCurrentQuestion();

        if (!$question) {
            throw new \Exception('Нет текущего вопроса');
        }

        $isCorrect = strtolower(trim($userAnswer)) === strtolower(trim($question['correct_answer']));

        QuizSessionAnswer::create(
            $this->pdo,
            $game['session_id'],
            $question['id'],
            $userAnswer,
            $isCorrect
        );

        if ($isCorrect) {
            QuizSession::incrementCorrect($this->pdo, $game['session_id']);
        }

        $game['current_index']++;
        $_SESSION['game'] = $game;

        $isFinished = $game['current_index'] >= count($game['questions']);

        if ($isFinished) {
            QuizSession::finish($this->pdo, $game['session_id']);
            unset($_SESSION['game']);

            // Получаем полные результаты игры
            $results = $this->getResults($game['session_id']);

            return [
                'is_correct' => $isCorrect,
                'correct_answer' => $question['correct_answer'],
                'is_finished' => true,
                'score' => $results['score'],
                'total_questions' => $results['total_questions'],
                'correct_count' => $results['correct_count'],
                'game_type_label' => $results['game_type_label']
            ];
        }

        return [
            'is_correct' => $isCorrect,
            'correct_answer' => $question['correct_answer'],
            'is_finished' => false,
            'progress' => [
                'current' => $game['current_index'],
                'total' => count($game['questions'])
            ]
        ];
    }


    public function hasActiveGame(): bool
    {
        return isset($_SESSION['game']) && isset($_SESSION['game']['questions']);
    }


    public function getGameInfo(): ?array
    {
        if (!$this->hasActiveGame()) {
            return null;
        }

        $game = $_SESSION['game'];
        return [
            'session_id' => $game['session_id'],
            'game_type' => $game['game_type'],
            'game_type_label' => self::GAME_TYPES[$game['game_type']] ?? $game['game_type'],
            'total_questions' => count($game['questions']),
            'current_question' => $game['current_index'] + 1,
            'progress' => round(($game['current_index'] / count($game['questions'])) * 100)
        ];
    }


    public function getResults(int $sessionId): array
    {
        $session = QuizSession::find($this->pdo, $sessionId);
        $answers = QuizSessionAnswer::findBySession($this->pdo, $sessionId);

        $correctCount = 0;
        foreach ($answers as $answer) {
            if ($answer['is_correct']) {
                $correctCount++;
            }
        }

        $total = count($answers);
        $score = $total > 0 ? round(($correctCount / $total) * 100, 2) : 0;

        return [
            'session' => $session,
            'answers' => $answers,
            'total_questions' => $total,
            'correct_count' => $correctCount,
            'score' => $score,
            'game_type_label' => self::GAME_TYPES[$session['game_type']] ?? $session['game_type']
        ];
    }


    public function cancelGame(): void
    {
        unset($_SESSION['game']);
    }
}