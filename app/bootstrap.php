<?php
declare(strict_types=1);

const ROOT = __DIR__ . '/..';
const TOPICS = ['characters' => 'Персонажи', 'world' => 'Мир', 'arcs' => 'Арки'];
const PAGE_SIZE = 6;
date_default_timezone_set('Europe/Astrakhan');
header("Content-Security-Policy: default-src 'self'; img-src 'self' blob:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    http_response_code(500);
    echo 'Журнал временно недоступен. Повторите попытку позже.';
});

function db(): PDO
{
    static $connection;
    if (!$connection) {
        $config = require ROOT . '/config.php';
        $connection = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $connection;
}

function query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function imageUrl(string $path): string
{
    $url = '/' . $path;
    // У загруженных редактором файлов уже есть уникальные имена.
    if (!str_starts_with($path, 'assets/art/')) {
        return $url;
    }
    $file = ROOT . '/public_html/' . $path;
    return is_file($file) ? $url . '?v=' . filemtime($file) : $url;
}

function field(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

function readTime(string $body): int
{
    return max(1, (int)ceil(mb_strlen($body) / 950));
}

function dateLabel(string $date): string
{
    $months = ['янв', 'фев', 'мар', 'апр', 'мая', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];
    $d = new DateTimeImmutable($date);
    return $d->format('j') . ' ' . $months[(int)$d->format('n') - 1] . ' ' . $d->format('Y');
}

function linkTo(array $post): string
{
    return '/post.php?slug=' . rawurlencode($post['slug']);
}

function render(string $view, array $values): never
{
    extract($values, EXTR_SKIP);
    require ROOT . '/views/layout.php';
    exit;
}

function missing(): never
{
    http_response_code(404);
    render('missing', ['title' => 'Страница не найдена']);
}

require __DIR__ . '/posts.php';
