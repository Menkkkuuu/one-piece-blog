<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    exit;
}
$login = $argv[1] ?? 'editor';
$password = rtrim((string)fgets(STDIN), "\r\n");
if (strlen($password) < 12 || !preg_match('/^[a-zA-Z0-9_-]{3,50}$/D', $login)) {
    fwrite(STDERR, "Логин от 3 до 50 латинских букв, цифр, дефисов и подчёркиваний. Пароль от 12 символов.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "INSERT INTO users (login, password_hash) VALUES ('$login', '$hash');\n";
