<?php

require_once __DIR__ . '/../config/config.php';

use App\Database\Connection;
use App\Models\User;

echo "Создание администратора\n";
echo "------------------------\n";

$pdo = Connection::get();

$username = readline('Имя пользователя: ');
if (empty($username)) {
    echo "Ошибка: имя не может быть пустым\n";
    exit(1);
}

$email = readline('Email: ');
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Ошибка: введите корректный email\n";
    exit(1);
}

$password = readline('Пароль (минимум 6 символов): ');
if (strlen($password) < 6) {
    echo "Ошибка: пароль должен содержать минимум 6 символов\n";
    exit(1);
}

if (User::usernameExists($pdo, $username)) {
    echo "Ошибка: пользователь с именем '$username' уже существует\n";
    exit(1);
}

if (User::emailExists($pdo, $email)) {
    echo "Ошибка: пользователь с email '$email' уже существует\n";
    exit(1);
}

$userId = User::create($pdo, [
    'username' => $username,
    'email' => $email,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'admin'
]);

echo "Администратор успешно создан! ID: $userId\n";