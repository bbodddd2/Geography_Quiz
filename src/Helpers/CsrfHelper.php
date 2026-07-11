<?php

namespace App\Helpers;

use App\Core\Session;

class CsrfHelper
{

    public static function generateToken(): string
    {

        $token = bin2hex(random_bytes(32));

        // Сохраняем в сессии
        Session::set('csrf_token', $token);

        return $token;
    }


    public static function getToken(): string
    {
        if (!Session::has('csrf_token')) {
            return self::generateToken();
        }
        return Session::get('csrf_token');
    }


    public static function validateToken(?string $token): bool
    {
        // Если токен не передан или пустой
        if (empty($token)) {
            return false;
        }


        if (!Session::has('csrf_token')) {
            return false;
        }

        return hash_equals(Session::get('csrf_token'), $token);
    }


    public static function clearToken(): void
    {
        Session::remove('csrf_token');
    }


    public static function getHiddenField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::getToken() . '">';
    }
}