<?php

namespace App\Models;

use PDO;

class User
{

    public static function create(PDO $pdo, array $data): int
    {
        $sql = "
            INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :password_hash, :role)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'] ?? 'user'
        ]);
        return (int) $pdo->lastInsertId();
    }


    public static function find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }


    public static function findByUsername(PDO $pdo, string $username): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $result = $stmt->fetch();
        return $result ?: null;
    }


    public static function findByEmail(PDO $pdo, string $email): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }


    public static function usernameExists(PDO $pdo, string $username): bool
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        return (int) $stmt->fetchColumn() > 0;
    }


    public static function emailExists(PDO $pdo, string $email): bool
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (int) $stmt->fetchColumn() > 0;
    }


    public static function setBlocked(PDO $pdo, int $id, bool $blocked): void
    {
        $stmt = $pdo->prepare("UPDATE users SET is_blocked = :blocked WHERE id = :id");
        $stmt->execute(['blocked' => $blocked, 'id' => $id]);
    }


    public static function all(PDO $pdo): array
    {
        return $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
    }


    public static function count(PDO $pdo): int
    {
        return (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}