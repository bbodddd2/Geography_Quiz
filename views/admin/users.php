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
    <title>Пользователи</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Пользователи</h1>
        <div>
            <a href="/admin" class="btn btn-secondary" style="padding: 6px 16px; font-size: 14px;">Назад</a>
            <a href="/logout" class="btn btn-danger" style="padding: 6px 16px; font-size: 14px;">Выйти</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="flash flash-success"><?= $success ?></div>
    <?php endif; ?>

    <div style="overflow-x: auto;">
        <table style="width:100%; border-collapse: collapse; background: #E5E5E5; border-radius: 8px; overflow: hidden; color: #000000;">
            <thead>
            <tr style="background: #14213D; color: #FFFFFF;">
                <th style="padding: 12px 16px; text-align: left;">ID</th>
                <th style="padding: 12px 16px; text-align: left;">Имя</th>
                <th style="padding: 12px 16px; text-align: left;">Email</th>
                <th style="padding: 12px 16px; text-align: left;">Роль</th>
                <th style="padding: 12px 16px; text-align: left;">Статус</th>
                <th style="padding: 12px 16px; text-align: left;">Действие</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr style="border-bottom: 1px solid #ccc;">
                    <td style="padding: 10px 16px;"><?= $user['id'] ?></td>
                    <td style="padding: 10px 16px;"><?= htmlspecialchars($user['username']) ?></td>
                    <td style="padding: 10px 16px;"><?= htmlspecialchars($user['email']) ?></td>
                    <td style="padding: 10px 16px;"><?= $user['role'] === 'admin' ? 'Админ' : 'Пользователь' ?></td>
                    <td style="padding: 10px 16px;">
                                <span style="color: <?= $user['is_blocked'] ? '#dc3545' : '#28a745' ?>;">
                                    <?= $user['is_blocked'] ? 'Заблокирован' : 'Активен' ?>
                                </span>
                    </td>
                    <td style="padding: 10px 16px;">
                        <?php if ($user['id'] != Session::getUserId()): ?>
                            <form method="POST" action="/admin/users" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <?php if ($user['is_blocked']): ?>
                                    <input type="hidden" name="action" value="unblock">
                                    <button type="submit" class="btn btn-success" style="padding: 4px 12px; font-size: 12px;">Разблокировать</button>
                                <?php else: ?>
                                    <input type="hidden" name="action" value="block">
                                    <button type="submit" class="btn btn-danger" style="padding: 4px 12px; font-size: 12px;">Заблокировать</button>
                                <?php endif; ?>
                            </form>
                        <?php else: ?>
                            <span style="font-size: 12px; color: #555;">Это вы</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>