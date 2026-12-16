<?php
declare(strict_types=1);

function feed(string $topic, string $search, int $page): array
{
    $clauses = [];
    $params = [];
    if ($topic !== '') {
        $clauses[] = 'topic = ?';
        $params[] = $topic;
    }
    if ($search !== '') {
        $clauses[] = "(title LIKE ? ESCAPE '!' OR body LIKE ? ESCAPE '!')";
        $pattern = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        array_push($params, $pattern, $pattern);
    }
    $where = $clauses ? ' WHERE ' . implode(' AND ', $clauses) : '';
    $total = (int)query('SELECT COUNT(*) FROM posts' . $where, $params)->fetchColumn();
    $pages = max(1, (int)ceil($total / PAGE_SIZE));
    if ($page < 1 || $page > $pages) {
        missing();
    }
    $offset = ($page - 1) * PAGE_SIZE;
    $sql = 'SELECT * FROM posts' . $where . ' ORDER BY id DESC LIMIT ' . PAGE_SIZE . ' OFFSET ' . $offset;
    $posts = query($sql, $params)->fetchAll();
    return compact('posts', 'total', 'pages');
}

function gallery(int $id): array
{
    return query('SELECT * FROM post_images WHERE post_id=? ORDER BY position, id', [$id])->fetchAll();
}

function findPost(int $id): array
{
    return query('SELECT * FROM posts WHERE id=?', [$id])->fetch() ?: missing();
}

function excerpt(string $content): string
{
    $lead = explode("\n", $content)[0];
    return mb_strlen($lead) <= 144 ? $lead : rtrim(mb_substr($lead, 0, 141)) . '…';
}
