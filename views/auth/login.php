<?php
use App\Core\Session;
Session::start();

$error = Session::getFlash('error');
$success = Session::getFlash('success');
$old = $_SESSION['_old_login'] ?? ['username' => ''];
unset($_SESSION['_old_login']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вход</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <h1>Вход</h1>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="flash flash-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="/login">
        <input type="hidden" name="csrf_token" value="<?= \App\Helpers\CsrfHelper::getToken() ?>">

        <div class="form-group">
            <label>Имя пользователя</label>
            <input type="text" name="username" value="<?= htmlspecialchars($old['username']) ?>" required>
        </div>

        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Войти</button>
    </form>

    <div style="margin-top: 20px; text-align: center; color: #E5E5E5;">
        Нет аккаунта? <a href="/register">Зарегистрироваться</a>
    </div>
</div>
</body>
</html>