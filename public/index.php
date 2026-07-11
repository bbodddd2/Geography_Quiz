<?php

require_once __DIR__ . '/../config/config.php';

use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\QuizController;

Session::start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) {
    case '/':
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>География</title>
            <link rel="stylesheet" href="/css/style.css">
        </head>
        <body>
        <div class="container" style="text-align: center;">
            <h1>География</h1>
            <p style="color: #E5E5E5; font-size: 18px; margin: 20px 0;">
                Викторина по географии
            </p>
            <?php if (Session::isLoggedIn()): ?>
                <p style="color: #FCA311; margin-bottom: 20px;">
                    Привет, <?= htmlspecialchars($_SESSION['username'] ?? 'Пользователь') ?>
                </p>
                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <a href="/quiz" class="btn btn-primary">Играть</a>
                    <a href="/stats" class="btn btn-secondary">Статистика</a>
                    <a href="/logout" class="btn btn-danger">Выйти</a>
                </div>
            <?php else: ?>
                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <a href="/login" class="btn btn-primary">Войти</a>
                    <a href="/register" class="btn btn-secondary">Регистрация</a>
                </div>
            <?php endif; ?>
        </div>
        </body>
        </html>
        <?php
        break;

    case '/register':
        $controller = new AuthController();
        if ($method === 'GET') {
            $controller->showRegister();
        } else {
            $controller->register();
        }
        break;

    case '/login':
        $controller = new AuthController();
        if ($method === 'GET') {
            $controller->showLogin();
        } else {
            $controller->login();
        }
        break;

    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case '/quiz':
        $controller = new QuizController();
        $controller->index();
        break;

    case '/quiz/start':
        if ($method === 'POST') {
            $controller = new QuizController();
            $controller->start();
        } else {
            http_response_code(405);
            echo 'Метод не разрешен';
        }
        break;

    case '/quiz/play':
        $controller = new QuizController();
        $controller->play();
        break;

    case '/quiz/answer':
        if ($method === 'POST') {
            $controller = new QuizController();
            $controller->answer();
        } else {
            http_response_code(405);
            echo 'Метод не разрешен';
        }
        break;

    case '/quiz/result':
        $controller = new QuizController();
        $controller->result();
        break;

    case '/quiz/cancel':
        $controller = new QuizController();
        $controller->cancel();
        break;

    case '/stats':
        $controller = new QuizController();
        $controller->stats();
        break;
    case '/admin':
        $controller = new QuizController();
        $controller->admin();
        break;

    case '/admin/users':
        $controller = new QuizController();
        $controller->adminUsers();
        break;

    case '/admin/sync':
        $controller = new QuizController();
        $controller->adminSync();
        break;

    case '/admin/refresh':
        if ($method === 'POST') {
            $controller = new QuizController();
            $controller->adminRefresh();
        } else {
            http_response_code(405);
            echo 'Метод не разрешен';
        }
        break;

    default:
        http_response_code(404);
        echo '404 - Страница не найдена';
        break;
}