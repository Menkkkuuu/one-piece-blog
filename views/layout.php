<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> · Grand Line — One Piece</title>
<link rel="icon" href="/assets/hat.svg">
<link rel="stylesheet" href="/assets/style.css">
<script defer src="/assets/app.js"></script>
</head>
<body>
<header><div class="wrap bar">
<a class="brand" href="/" aria-label="Grand Line, главная"><img src="/assets/hat.svg" alt="" width="58" height="48">GRAND <span>LINE</span></a>
<nav aria-label="Разделы">
<?php foreach (['' => 'Журнал'] + TOPICS as $key => $name): ?>
<a href="<?= $key ? '/?topic=' . $key : '/' ?>" <?= ($topic ?? null) === $key ? 'aria-current="page"' : '' ?>><?= $name ?></a>
<?php endforeach ?>
</nav>
<form class="search" role="search" action="/" method="get">
<?php if (!empty($topic)): ?><input type="hidden" name="topic" value="<?= h($topic) ?>"><?php endif ?>
<button aria-label="Искать"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/></svg></button>
<input type="search" name="q" placeholder="Поиск по журналу" aria-label="Поиск по журналу" maxlength="100" value="<?= h($search ?? '') ?>">
</form>
</div></header>
<main class="wrap"><?php require __DIR__ . '/' . $view . '.php'; ?></main>
<footer><div class="wrap"><span>Grand Line · Фан-журнал о One Piece</span><a href="/admin.php">Редакция</a></div></footer>
</body></html>
