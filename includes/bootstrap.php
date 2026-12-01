<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    static $user = null;

    if ($user !== null) {
        return $user;
    }

    $stmt = db()->prepare(
        'SELECT id, username, email, tickets, avatar, created_at FROM users WHERE id = ? LIMIT 1'
    );
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;

    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['username']);
    }

    return $user;
}

function user_avatar_url(?array $user): string
{
    $avatar = trim((string) ($user['avatar'] ?? ''));
    $relative = ltrim(str_replace('\\', '/', $avatar), '/');

    if ($relative !== '' && is_file(__DIR__ . '/../' . $relative)) {
        return '/' . $relative;
    }

    return '';
}

function require_guest(): void
{
    if (is_logged_in()) {
        header('Location: /index.php');
        exit;
    }
}

function require_auth(): void
{
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}
