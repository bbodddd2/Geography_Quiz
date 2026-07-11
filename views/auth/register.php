<?php
use App\Core\Session;
Session::start();

$errors = Session::getFlash('errors');
$success = Session::getFlash('success');
$old = $_SESSION['_old'] ?? ['username' => '', 'email' => ''];
unset($_SESSION['_old']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Регистрация</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <h1>Регистрация</h1>

    <?php if ($errors): ?>
        <div class="flash flash-error"><?= $errors ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="flash flash-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="/register">
        <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">

        <div class="form-group">
            <label>Имя пользователя</label>
            <input type="text" name="username" value="<?= htmlspecialchars($old['username']) ?>" required minlength="3">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required minlength="6">
        </div>

        <div class="form-group">
            <label>Подтверждение пароля</label>
            <input type="password" name="password_confirm" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Зарегистрироваться</button>
    </form>

    <div style="margin-top: 20px; text-align: center; color: #E5E5E5;">
        Уже есть аккаунт? <a href="/login">Войти</a>
    </div>
</div>
</body>
</html>