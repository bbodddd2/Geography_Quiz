<?php
use App\Core\Session;
use App\Helpers\AuthHelper;
Session::start();
AuthHelper::requireAdmin();

$error = Session::getFlash('error');
$success = Session::getFlash('success');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админка</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Админка</h1>
        <div>
            <span style="color: #E5E5E5; margin-right: 16px;"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
            <a href="/" class="btn btn-secondary" style="padding: 6px 16px; font-size: 14px;">На сайт</a>
            <a href="/logout" class="btn btn-danger" style="padding: 6px 16px; font-size: 14px;">Выйти</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="flash flash-success"><?= $success ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin: 20px 0;">
        <div style="background: #E5E5E5; border-radius: 8px; padding: 20px; text-align: center; color: #000000;">
            <div style="font-size: 32px; font-weight: 700; color: #14213D;"><?= $totalUsers ?? 0 ?></div>
            <div style="font-size: 14px; color: #555;">Пользователей</div>
        </div>
        <div style="background: #E5E5E5; border-radius: 8px; padding: 20px; text-align: center; color: #000000;">
            <div style="font-size: 32px; font-weight: 700; color: #14213D;"><?= $totalCountries ?? 0 ?></div>
            <div style="font-size: 14px; color: #555;">Стран</div>
        </div>
        <div style="background: #E5E5E5; border-radius: 8px; padding: 20px; text-align: center; color: #000000;">
            <div style="font-size: 32px; font-weight: 700; color: #14213D;"><?= $totalQuestions ?? 0 ?></div>
            <div style="font-size: 14px; color: #555;">Вопросов</div>
        </div>
        <div style="background: #E5E5E5; border-radius: 8px; padding: 20px; text-align: center; color: #000000;">
            <div style="font-size: 14px; color: #555;">Последняя синхронизация</div>
            <div style="font-size: 32px; font-weight: 700; color: <?= ($lastSync && $lastSync['status'] === 'success') ? '#28a745' : '#dc3545' ?>;">
                <?= $lastSync ? date('d.m.Y H:i', strtotime($lastSync['started_at'])) : 'Нет' ?>
            </div>
            <?php if ($lastSync): ?>
                <div style="font-size: 12px; color: <?= $lastSync['status'] === 'success' ? '#28a745' : '#dc3545' ?>;">
                    <?= $lastSync['status'] === 'success' ? 'Успешно' : 'Ошибка' ?>
                    <?php if ($lastSync['countries_count']): ?>
                        (<?= $lastSync['countries_count'] ?> стран)
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px; margin: 20px 0;">
        <?php if (isset($gameStats) && !empty($gameStats)): ?>
            <?php foreach ($gameStats as $type => $count): ?>
                <div style="background: #14213D; border: 1px solid #FCA311; border-radius: 8px; padding: 12px 16px; text-align: center; color: #FFFFFF;">
                    <div style="font-size: 13px; color: #E5E5E5;"><?= htmlspecialchars($type) ?></div>
                    <div style="font-size: 20px; font-weight: 700; color: #FCA311;"><?= $count ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 12px; flex-wrap: wrap; margin: 20px 0;">
        <a href="/admin/users" class="btn btn-primary">Пользователи</a>
        <a href="/admin/sync" class="btn btn-secondary">Логи синхронизации</a>
        <form method="POST" action="/admin/refresh" style="display: inline;">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">
            <button type="submit" class="btn btn-success" onclick="return confirm('Обновить данные из API?')">Обновить данные</button>
        </form>
    </div>
</div>
</body>
</html>