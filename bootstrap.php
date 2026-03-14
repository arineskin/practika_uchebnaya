<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(APP_BASE_PATH, '/');
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base;
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function redirect(string $path = ''): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return is_logged_in() && (current_user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Сначала войдите в систему.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        include __DIR__ . '/header.php';
        echo '<section class="panel panel--narrow"><h1>Доступ запрещен</h1><p>Эта страница доступна только администратору.</p></section>';
        include __DIR__ . '/footer.php';
        exit;
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function format_date(string $datetime): string
{
    $date = new DateTimeImmutable($datetime);

    return $date->format('d.m.Y H:i');
}

function truncate_text(string $text, int $limit = 200): string
{
    $plain = trim(strip_tags($text));
    $length = function_exists('mb_strlen') ? mb_strlen($plain) : strlen($plain);

    if ($length <= $limit) {
        return $plain;
    }

    $slice = function_exists('mb_substr')
        ? mb_substr($plain, 0, $limit - 1)
        : substr($plain, 0, $limit - 1);

    return rtrim($slice) . '…';
}

function normalize_text(string $text): string
{
    $text = trim($text);
    $text = preg_replace('/\R{3,}/u', "\n\n", $text) ?? $text;

    return $text;
}

function render_post_text(string $text): string
{
    $paragraphs = preg_split('/\R{2,}/u', trim($text)) ?: [];
    $html = [];

    foreach ($paragraphs as $paragraph) {
        $html[] = '<p>' . nl2br(e(trim($paragraph))) . '</p>';
    }

    return implode("\n", $html);
}

function asset_version(): string
{
    return '1.0.0';
}

function uploaded_image_url(?string $path): ?string
{
    if ($path === null || $path === '') {
        return null;
    }

    return url(ltrim($path, '/'));
}
