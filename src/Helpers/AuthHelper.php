<?php

namespace App\Helpers;

use App\Core\Session;

class AuthHelper
{
    public static function check(): bool
    {
        return Session::isLoggedIn();
    }

    public static function isAdmin(): bool
    {
        return Session::getUserRole() === 'admin';
    }

    public static function getUserId(): ?int
    {
        return Session::getUserId();
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            header('Location: /');
            exit;
        }
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            header('Location: /');
            exit;
        }
    }
}