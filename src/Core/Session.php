<?php

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

    }
    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;

    }

    public static  function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;

    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        return self::has('user_id');

    }

    public static function getUserId(): ?int
    {
        return self::get('user_id');
    }
    public static function getUserRole(): ?string
    {
        return self::get('user_role');
    }

    public static function login(int $userId , string $role): void
    {
        self::set('user_id', $userId);
        self::set('user_role', $role);
        self::regenerateId();

    }
    public static function regenerateId(): void
    {
        session_regenerate_id(true);
    }

    public static function logout(): void
    {
        self::destroy();
    }

    public static function setFlash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;

    }
    public static function getFlash(string $key, string $default = ''): string
    {
        $message = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $message;
    }

    public static function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }


}