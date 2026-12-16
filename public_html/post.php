<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$post = query('SELECT * FROM posts WHERE slug=?', [field($_GET, 'slug')])->fetch() ?: missing();
$id = (int)$post['id'];
$images = gallery($id);
$older = query('SELECT title, slug FROM posts WHERE id < ? ORDER BY id DESC LIMIT 1', [$id])->fetch();
$newer = query('SELECT title, slug FROM posts WHERE id > ? ORDER BY id LIMIT 1', [$id])->fetch();
$title = $post['title'];
$topic = $post['topic'];
render('article', compact('post', 'images', 'older', 'newer', 'title', 'topic'));
