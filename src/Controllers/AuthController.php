<?php

namespace App\Controllers;

use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\CsrfHelper;
use App\Models\User;
use App\Database\Connection;

class AuthController
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
        Session::start();
    }

    public function showRegister(): void
    {
        AuthHelper::requireGuest();
        CsrfHelper::generateToken();

        include __DIR__ . '/../../views/auth/register.php';
    }

    public function register(): void
    {
        AuthHelper::requireGuest();
        Session::start();

        if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
            Session::setFlash('error', 'Ошибка безопасности');
            header('Location: /register');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $errors = [];

        if (strlen($username) < 3) {
            $errors[] = 'Имя должно содержать минимум 3 символа';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Пароль должен содержать минимум 6 символов';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Пароли не совпадают';
        }
        if (User::usernameExists($this->pdo, $username)) {
            $errors[] = 'Имя уже занято';
        }
        if (User::emailExists($this->pdo, $email)) {
            $errors[] = 'Email уже зарегистрирован';
        }

        if (!empty($errors)) {
            $_SESSION['_old'] = [
                'username' => $username,
                'email' => $email
            ];
            Session::setFlash('errors', implode('<br>', $errors));
            header('Location: /register');
            exit;
        }

        User::create($this->pdo, [
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        Session::setFlash('success', 'Регистрация успешна! Войдите в систему.');
        header('Location: /login');
        exit;
    }

    public function showLogin(): void
    {
        AuthHelper::requireGuest();
        CsrfHelper::generateToken();

        include __DIR__ . '/../../views/auth/login.php';
    }

    public function login(): void
    {
        AuthHelper::requireGuest();
        Session::start();

        if (!CsrfHelper::validateToken($_POST['csrf_token'] ?? null)) {
            Session::setFlash('error', 'Ошибка безопасности');
            header('Location: /login');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['_old_login'] = ['username' => $username];
            Session::setFlash('error', 'Заполните все поля');
            header('Location: /login');
            exit;
        }

        $user = User::findByUsername($this->pdo, $username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $_SESSION['_old_login'] = ['username' => $username];
            Session::setFlash('error', 'Неверное имя или пароль');
            header('Location: /login');
            exit;
        }

        if ($user['is_blocked']) {
            $_SESSION['_old_login'] = ['username' => $username];
            Session::setFlash('error', 'Ваш аккаунт заблокирован');
            header('Location: /login');
            exit;
        }

        Session::login($user['id'], $user['role']);
        $_SESSION['username'] = $user['username'];

        Session::setFlash('success', 'Добро пожаловать, ' . $user['username'] . '!');
        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        Session::start();
        Session::logout();

        header('Location: /login');
        exit;
    }
}