<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$topic = field($_GET, 'topic');
$search = mb_substr(field($_GET, 'q'), 0, 100);
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if (!$page || ($topic !== '' && !isset(TOPICS[$topic]))) {
    missing();
}
$results = feed($topic, $search, $page);
$featured = [];
if ($topic === '' && $search === '' && $page === 1) {
    $featured = query('SELECT * FROM posts WHERE featured=1 ORDER BY id DESC LIMIT 3')->fetchAll();
}
$title = $search !== '' ? 'Поиск' : (TOPICS[$topic] ?? 'Журнал');
render('feed', $results + compact('topic', 'search', 'page', 'title', 'featured'));
