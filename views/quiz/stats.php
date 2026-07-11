<?php
use App\Core\Session;
Session::start();

$stats = $stats ?? [];
$sessions = $sessions ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Моя статистика</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Моя статистика</h1>
        <a href="/quiz" class="btn btn-secondary" style="padding: 6px 16px; font-size: 14px;">Назад</a>
    </div>

    <?php if (empty($stats)): ?>
        <p style="color: #E5E5E5;">У вас пока нет завершённых игр. Сыграйте первую викторину!</p>
        <a href="/quiz" class="btn btn-primary">Играть</a>
    <?php else: ?>
        <h2>Общая статистика по типам игр</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 16px;">
            <?php foreach ($stats as $stat): ?>
                <div style="background: #E5E5E5; border-radius: 8px; padding: 16px; color: #000000;">
                    <div style="font-weight: 700; font-size: 16px; color: #14213D;"><?= htmlspecialchars($stat['game_type']) ?></div>
                    <div style="font-size: 13px; margin-top: 6px;">
                        Игр: <?= $stat['games_played'] ?><br>
                        Вопросов: <?= $stat['total_questions'] ?><br>
                        Правильно: <?= $stat['total_correct'] ?><br>
                        <strong>Средний балл: <?= $stat['avg_score'] ?>%</strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top: 30px;">История игр</h2>
        <div style="background: #E5E5E5; border-radius: 8px; padding: 16px; color: #000000; max-height: 300px; overflow-y: auto;">
            <?php foreach ($sessions as $session): ?>
                <div style="padding: 8px 0; border-bottom: 1px solid #ccc;">
                    <span style="font-weight: 600;"><?= htmlspecialchars($session['game_type']) ?></span>
                    <span style="float: right;">
                            <?= $session['correct_count'] ?> / <?= $session['total_questions'] ?>
                            (<?= $session['total_questions'] > 0 ? round(($session['correct_count'] / $session['total_questions']) * 100) : 0 ?>%)
                        </span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>