<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/editor.php';

ini_set('session.use_strict_mode', '1');
session_name('grandline');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];
$loggedIn = isset($_SESSION['admin']);
$action = field($_GET, 'action');
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;
if ($id === false || $id < 0 || (isset($_GET['id']) && !$id)) {
    missing();
}
$error = '';
function redirectAdmin(string $path = '/admin.php'): never
{
    header('Location: ' . $path, true, 303);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, field($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Сессия истекла или превышен лимит загрузки. Обновите страницу и проверьте размер файлов.');
    }
    if ($action === 'login') {
        $user = query('SELECT * FROM users WHERE login=?', [field($_POST, 'login')])->fetch();
        if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION = ['admin' => $user['id']];
            redirectAdmin();
        }
        usleep(450000);
        $error = 'Проверьте логин и пароль.';
    } elseif (!$loggedIn) {
        http_response_code(403);
        exit('Войдите в редакцию.');
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        redirectAdmin('/');
    } else {
        try {
            if ($action === 'delete' && $id > 0) {
                deletePost($id, (int)field($_POST, 'revision'));
                redirectAdmin();
            }
            if ($action === 'edit' && $id >= 0) {
                $saved = savePost($id, $_POST, $_FILES);
                redirectAdmin(linkTo(findPost($saved)));
            }
            missing();
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }
    }
}
$title = 'Редакция';
if (!$loggedIn) {
    render('login', compact('title', 'error', 'csrf'));
}
if ($action === 'edit') {
    $post = $id ? findPost($id) : ['title'=>'', 'body'=>'', 'topic'=>'characters', 'revision'=>0];
    $images = $id ? gallery($id) : [];
    if ($error !== '') {
        foreach (['title','body','topic','revision'] as $name) {
            $post[$name] = field($_POST, $name);
        }
    }
    render('edit', compact('title', 'error', 'csrf', 'id', 'post', 'images'));
}
$posts = query('SELECT id, slug, title, revision FROM posts ORDER BY id DESC')->fetchAll();
render('admin', compact('title', 'error', 'csrf', 'posts'));
