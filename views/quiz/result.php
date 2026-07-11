<?php
use App\Core\Session;
Session::start();

$result = $result ?? [];
$score = $result['score'] ?? 0;
$total = $result['total_questions'] ?? 0;
$correct = $result['correct_count'] ?? 0;
$gameType = $result['game_type_label'] ?? 'Игра';

if ($score >= 90) $grade = 'Отлично!';
elseif ($score >= 70) $grade = 'Хорошо!';
elseif ($score >= 50) $grade = 'Учитесь лучше!';
else $grade = 'Попробуйте еще раз!';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Результаты</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="font-size: 20px; border-bottom: none; padding-bottom: 0; margin-bottom: 0;">Результаты</h2>
        <span style="color: #E5E5E5; font-size: 14px;"><?= htmlspecialchars($gameType) ?></span>
    </div>

    <div style="background: #E5E5E5; border-radius: 12px; padding: 40px; text-align: center; color: #000000;">
        <div style="font-size: 28px; font-weight: 700; color: #14213D;"><?= $grade ?></div>
        <div style="font-size: 72px; font-weight: 700; color: #FCA311; margin: 10px 0;"><?= $score ?>%</div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 20px;">
            <div style="background: #FFFFFF; padding: 16px; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: #14213D;"><?= $total ?></div>
                <div style="font-size: 13px; color: #555;">Всего</div>
            </div>
            <div style="background: #FFFFFF; padding: 16px; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: #28a745;"><?= $correct ?></div>
                <div style="font-size: 13px; color: #555;">Правильно</div>
            </div>
            <div style="background: #FFFFFF; padding: 16px; border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: #dc3545;"><?= $total - $correct ?></div>
                <div style="font-size: 13px; color: #555;">Неправильно</div>
            </div>
        </div>
    </div>

    <?php if (isset($result['answers']) && $result['answers']): ?>
        <h3 style="margin-top: 30px;">Подробные ответы</h3>
        <div style="max-height: 300px; overflow-y: auto;">
            <?php foreach ($result['answers'] as $answer): ?>
                <?php
                $prompt = json_decode($answer['prompt_data'], true);
                $questionText = $prompt['question_text'] ?? 'Вопрос';
                ?>
                <div style="padding: 12px 16px; border-radius: 6px; margin-bottom: 8px; <?= $answer['is_correct'] ? 'background: #d4edda; color: #155724;' : 'background: #f8d7da; color: #721c24;' ?>">
                    <strong>Вопрос:</strong> <?= htmlspecialchars($questionText) ?><br>
                    <strong>Ваш ответ:</strong> <?= htmlspecialchars($answer['user_answer']) ?>
                    <?php if (!$answer['is_correct']): ?>
                        <br><strong>Правильный:</strong> <?= htmlspecialchars($answer['correct_answer']) ?>
                    <?php endif; ?>
                    <span style="float: right;"><?= $answer['is_correct'] ? 'Верно' : 'Неверно' ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top: 30px; display: flex; gap: 12px; justify-content: center;">
        <a href="/quiz" class="btn btn-primary">Играть снова</a>
        <a href="/" class="btn btn-secondary">На главную</a>
    </div>
</div>
</body>
</html>