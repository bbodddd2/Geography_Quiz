<?php

namespace App\Controllers;


use App\Models\User;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\CsrfHelper;
use App\Database\Connection;
use App\Services\GameService;
use App\Models\Question;
use App\Models\QuizSession;
use App\Models\Country;
use App\Models\ApiSyncLog;
use App\Services\CountryImporter;

class QuizController
{
    private GameService $gameService;
    private $pdo;

    public function __construct()
    {
        Session::start();
        AuthHelper::requireLogin();

        $this->pdo = Connection::get();
        $this->gameService = new GameService($this->pdo, Session::getUserId());
    }

    public function index(): void
    {
        $gameTypes = GameService::GAME_TYPES;

        $availableTypes = [];
        foreach ($gameTypes as $type => $label) {
            $count = Question::countByType($this->pdo, $type);
            if ($count > 0) {
                $availableTypes[$type] = [
                    'label' => $label,
                    'count' => $count
                ];
            }
        }

        include __DIR__ . '/../../views/quiz/index.php';
    }

    public function start(): void
    {
        if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
            Session::setFlash('error', 'Ошибка безопасности');
            header('Location: /quiz');
            exit;
        }

        $gameType = $_POST['game_type'] ?? null;
        $questionCount = (int) ($_POST['question_count'] ?? 10);
        $region = $_POST['region'] ?? null;

        if (!$gameType || !isset(GameService::GAME_TYPES[$gameType])) {
            Session::setFlash('error', 'Выберите тип игры');
            header('Location: /quiz');
            exit;
        }

        try {
            $this->gameService->startGame($gameType, $questionCount, $region);
            header('Location: /quiz/play');
            exit;
        } catch (\Exception $e) {
            Session::setFlash('error', $e->getMessage());
            header('Location: /quiz');
            exit;
        }
    }

    public function play(): void
    {
        if (!$this->gameService->hasActiveGame()) {
            Session::setFlash('error', 'Нет активной игры');
            header('Location: /quiz');
            exit;
        }

        $question = $this->gameService->getCurrentQuestion();
        $gameInfo = $this->gameService->getGameInfo();

        if (!$question) {
            header('Location: /quiz/result');
            exit;
        }

        include __DIR__ . '/../../views/quiz/play.php';
    }

    public function answer(): void
    {
        if (!$this->gameService->hasActiveGame()) {
            Session::setFlash('error', 'Нет активной игры');
            header('Location: /quiz');
            exit;
        }

        if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
            Session::setFlash('error', 'Ошибка безопасности');
            header('Location: /quiz/play');
            exit;
        }

        $userAnswer = $_POST['answer'] ?? '';

        if (empty($userAnswer)) {
            Session::setFlash('error', 'Выберите ответ');
            header('Location: /quiz/play');
            exit;
        }

        $result = $this->gameService->checkAnswer($userAnswer);

        if ($result['is_finished']) {
            $_SESSION['result'] = $result;
            header('Location: /quiz/result');
            exit;
        }

        header('Location: /quiz/play');
        exit;
    }

    public function result(): void
    {
        $result = $_SESSION['result'] ?? null;

        if (!$result || !isset($result['score'])) {
            $sessions = QuizSession::findByUser($this->pdo, Session::getUserId());
            if (!empty($sessions)) {
                $lastSession = $sessions[0];
                $result = $this->gameService->getResults($lastSession['id']);
            } else {
                Session::setFlash('error', 'Нет завершенных игр');
                header('Location: /quiz');
                exit;
            }
        }

        unset($_SESSION['result']);

        include __DIR__ . '/../../views/quiz/result.php';
    }

    public function cancel(): void
    {
        $this->gameService->cancelGame();
        Session::setFlash('info', 'Игра отменена');
        header('Location: /quiz');
        exit;
    }

    public function stats(): void
    {
        $userId = Session::getUserId();

        $stats = QuizSession::getUserStats($this->pdo, $userId);
        $sessions = QuizSession::findByUser($this->pdo, $userId);

        include __DIR__ . '/../../views/quiz/stats.php';
    }
    public function admin(): void
    {
        AuthHelper::requireAdmin();

        $users = User::all($this->pdo);
        $totalUsers = User::count($this->pdo);
        $totalCountries = Country::count($this->pdo);
        $totalQuestions = Question::count($this->pdo);
        $lastSync = ApiSyncLog::latest($this->pdo);

        $gameStats = [];
        $types = ['flag_to_country', 'country_to_flag', 'country_to_capital', 'capital_to_country', 'random_fact'];
        foreach ($types as $type) {
            $gameStats[$type] = Question::countByType($this->pdo, $type);
        }

        include __DIR__ . '/../../views/admin/dashboard.php';
    }

    public function adminUsers(): void
    {
        AuthHelper::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['user_id'])) {
            if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
                Session::setFlash('error', 'Ошибка безопасности');
                header('Location: /admin/users');
                exit;
            }

            $userId = (int) $_POST['user_id'];
            $blocked = $_POST['action'] === 'block' ? true : false;
            User::setBlocked($this->pdo, $userId, $blocked);

            Session::setFlash('success', 'Статус пользователя обновлён');
            header('Location: /admin/users');
            exit;
        }

        $users = User::all($this->pdo);
        include __DIR__ . '/../../views/admin/users.php';
    }

    public function adminSync(): void
    {
        AuthHelper::requireAdmin();

        $logs = [];
        $stmt = $this->pdo->query("SELECT * FROM api_sync_log ORDER BY started_at DESC LIMIT 20");
        $logs = $stmt->fetchAll();

        include __DIR__ . '/../../views/admin/sync.php';
    }

    public function adminRefresh(): void
    {
        AuthHelper::requireAdmin();

        if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
            Session::setFlash('error', 'Ошибка безопасности');
            header('Location: /admin');
            exit;
        }

        try {
            $importer = new \App\Services\CountryImporter($_ENV['RESTCOUNTRIES_API_KEY']);
            $count = $importer->import($this->pdo);
            Session::setFlash('success', "Данные обновлены. Импортировано $count стран");
        } catch (Exception $e) {
            Session::setFlash('error', 'Ошибка обновления: ' . $e->getMessage());
        }

        header('Location: /admin');
        exit;
    }
}