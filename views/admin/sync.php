<?php
use App\Core\Session;
use App\Helpers\AuthHelper;
Session::start();
AuthHelper::requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Логи синхронизации</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Логи синхронизации</h1>
        <div>
            <a href="/admin" class="btn btn-secondary" style="padding: 6px 16px; font-size: 14px;">Назад</a>
            <a href="/logout" class="btn btn-danger" style="padding: 6px 16px; font-size: 14px;">Выйти</a>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table style="width:100%; border-collapse: collapse; background: #E5E5E5; border-radius: 8px; overflow: hidden; color: #000000;">
            <thead>
            <tr style="background: #14213D; color: #FFFFFF;">
                <th style="padding: 12px 16px; text-align: left;">ID</th>
                <th style="padding: 12px 16px; text-align: left;">Начало</th>
                <th style="padding: 12px 16px; text-align: left;">Окончание</th>
                <th style="padding: 12px 16px; text-align: left;">Статус</th>
                <th style="padding: 12px 16px; text-align: left;">Стран</th>
                <th style="padding: 12px 16px; text-align: left;">Ошибка</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #555;">Нет записей</td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <tr style="border-bottom: 1px solid #ccc;">
                        <td style="padding: 10px 16px;"><?= $log['id'] ?></td>
                        <td style="padding: 10px 16px;"><?= date('d.m.Y H:i:s', strtotime($log['started_at'])) ?></td>
                        <td style="padding: 10px 16px;">
                            <?= $log['finished_at'] ? date('d.m.Y H:i:s', strtotime($log['finished_at'])) : '-' ?>
                        </td>
                        <td style="padding: 10px 16px;">
                                    <span style="color: <?= $log['status'] === 'success' ? '#28a745' : ($log['status'] === 'failed' ? '#dc3545' : '#FCA311') ?>;">
                                        <?= $log['status'] === 'success' ? 'Успешно' : ($log['status'] === 'failed' ? 'Ошибка' : 'Выполняется') ?>
                                    </span>
                        </td>
                        <td style="padding: 10px 16px;"><?= $log['countries_count'] ?? '-' ?></td>
                        <td style="padding: 10px 16px; max-width: 200px; font-size: 13px; color: #dc3545;">
                            <?= htmlspecialchars($log['error_message'] ?? '-') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>