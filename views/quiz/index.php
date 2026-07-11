<?php
use App\Core\Session;
Session::start();

$error = Session::getFlash('error');
$info = Session::getFlash('info');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Викторина по географии</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>География</h1>
        <div>
            <span class="user-info"><?= htmlspecialchars($_SESSION['username'] ?? 'Пользователь') ?></span>
            <a href="/logout" class="btn btn-danger" style="padding: 6px 16px; font-size: 14px;">Выйти</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($info): ?>
        <div class="flash flash-info"><?= $info ?></div>
    <?php endif; ?>

    <h2>Выберите викторину</h2>
    <p style="color: #E5E5E5; margin-bottom: 20px;">Доступно <?= count($availableTypes) ?> типов игр</p>

    <div class="game-grid">
        <?php foreach ($availableTypes as $type => $data): ?>
            <form method="POST" action="/quiz/start" class="game-card">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">
                <input type="hidden" name="game_type" value="<?= $type ?>">
                <input type="hidden" name="question_count" value="10">

                <h3><?= $data['label'] ?></h3>
                <p>Вопросов: <span class="count"><?= $data['count'] ?></span></p>
                <button type="submit" class="btn btn-primary" style="width:100%; margin-top:12px;">Начать</button>
            </form>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E5E5E5;">
        <a href="/stats" class="btn btn-secondary">Статистика</a>
    </div>
</div>
</body>
</html>