<?php
use App\Core\Session;
Session::start();

$question = $question ?? null;
$gameInfo = $gameInfo ?? null;

if (!$question) {
    header('Location: /quiz');
    exit;
}

$options = json_decode($question['options'], true);
$prompt = json_decode($question['prompt_data'], true);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вопрос <?= $gameInfo['current_question'] ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="font-size: 20px; border-bottom: none; padding-bottom: 0; margin-bottom: 0;"><?= htmlspecialchars($gameInfo['game_type_label']) ?></h2>
        <a href="/quiz/cancel" class="btn btn-danger" style="padding: 6px 16px; font-size: 14px;" onclick="return confirm('Отменить игру?')">Отменить</a>
    </div>

    <div style="display: flex; justify-content: space-between; color: #E5E5E5; font-size: 14px; margin-bottom: 4px;">
        <span>Вопрос <?= $gameInfo['current_question'] ?> из <?= $gameInfo['total_questions'] ?></span>
        <span><?= $gameInfo['progress'] ?>%</span>
    </div>

    <div class="progress-bar">
        <div class="progress-fill" style="width: <?= $gameInfo['progress'] ?>%;"></div>
    </div>

    <div class="question-box">
        <div class="question-text">
            <?= htmlspecialchars($prompt['question_text'] ?? 'Вопрос') ?>
        </div>

        <?php if (isset($prompt['flag_url']) && $prompt['flag_url']): ?>
            <img src="<?= htmlspecialchars($prompt['flag_url']) ?>" alt="Флаг" class="flag-img">
        <?php endif; ?>

        <?php if (isset($prompt['country_name']) && !isset($prompt['flag_url'])): ?>
            <div style="font-size: 20px; font-weight: 700; color: #14213D; margin: 10px 0;">
                <?= htmlspecialchars($prompt['country_name']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($prompt['fact_text'])): ?>
            <div style="font-size: 18px; background: #FFFFFF; padding: 16px; border-radius: 8px; margin: 10px 0; color: #000000; border-left: 4px solid #FCA311;">
                <?= htmlspecialchars($prompt['fact_text']) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/quiz/answer" class="options" style="text-align: left;">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">

            <?php foreach ($options as $index => $option): ?>
                <label class="option">
                    <input type="radio" name="answer" value="<?= htmlspecialchars($option) ?>" required>
                    <?php if (filter_var($option, FILTER_VALIDATE_URL) && preg_match('/\.(png|jpg|jpeg|gif|svg|webp)$/i', $option)): ?>
                        <img src="<?= htmlspecialchars($option) ?>" alt="Флаг" style="max-height: 40px; vertical-align: middle; border-radius: 4px;">
                    <?php else: ?>
                        <?= htmlspecialchars($option) ?>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">Ответить</button>
        </form>
    </div>
</div>
</body>
</html>