<?php
declare(strict_types=1);

require __DIR__ . '/images.php';

function lockedPost(int $id, int $revision): array
{
    $post = query('SELECT * FROM posts WHERE id=? FOR UPDATE', [$id])->fetch();
    if (!$post || (int)$post['revision'] !== $revision) {
        throw new DomainException('Запись уже изменена или удалена. Обновите страницу.');
    }
    return $post;
}

function savePost(int $id, array $data, array $files): int
{
    $title = field($data, 'title');
    $body = field($data, 'body');
    $topic = field($data, 'topic');
    if ($title === '' || mb_strlen($title) > 150 || $body === '' || mb_strlen($body) > 30000 || !isset(TOPICS[$topic])) {
        throw new DomainException('Проверьте заголовок, рубрику и текст статьи.');
    }
    $discard = array_map('intval', (array)($data['remove'] ?? []));
    $additions = [];
    foreach ($files['gallery']['error'] ?? [] as $i => $error) {
        if ($error !== UPLOAD_ERR_NO_FILE) {
            $additions[] = ['error' => $error, 'tmp_name' => $files['gallery']['tmp_name'][$i],
                'size' => $files['gallery']['size'][$i]];
        }
    }
    if (count($additions) > MAX_GALLERY) {
        throw new DomainException('В галерее может быть до шести изображений.');
    }
    $created = [];
    $unused = [];
    $cover = null;
    try {
        if (($files['cover']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $cover = storeUpload($files['cover'], $created);
        }
        if (!$id && !$cover) {
            throw new DomainException('Выберите обложку.');
        }
        $newGallery = [];
        foreach ($additions as $file) {
            $newGallery[] = storeUpload($file, $created);
        }
        db()->beginTransaction();
        if ($id) {
            $post = lockedPost($id, (int)($data['revision'] ?? 0));
            if ($cover) {
                $unused[] = $post['cover'];
            }
            query('UPDATE posts SET title=?, body=?, topic=?, cover=?, revision=revision+1 WHERE id=?',
                [$title, $body, $topic, $cover ?? $post['cover'], $id]);
        } else {
            query('INSERT INTO posts (slug,title,body,topic,cover) VALUES (?,?,?,?,?)',
                [bin2hex(random_bytes(8)), $title, $body, $topic, $cover]);
            $id = (int)db()->lastInsertId();
        }
        $position = 0;
        foreach (gallery($id) as $image) {
            if (in_array((int)$image['id'], $discard, true)) {
                $unused[] = $image['path'];
                query('DELETE FROM post_images WHERE id=?', [$image['id']]);
            } else {
                query('UPDATE post_images SET position=? WHERE id=?', [++$position, $image['id']]);
            }
        }
        foreach ($newGallery as $path) {
            query('INSERT INTO post_images (post_id,path,position) VALUES (?,?,?)', [$id, $path, ++$position]);
        }
        if ($position < 1 || $position > MAX_GALLERY) {
            throw new DomainException('Оставьте в галерее от одного до шести изображений.');
        }
        db()->commit();
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        removeUploads($created);
        throw $e;
    }
    removeUploads($unused);
    return $id;
}

function deletePost(int $id, int $revision): void
{
    db()->beginTransaction();
    try {
        $post = lockedPost($id, $revision);
        $unused = array_column(gallery($id), 'path');
        $unused[] = $post['cover'];
        query('DELETE FROM posts WHERE id=?', [$id]);
        db()->commit();
    } catch (Throwable $e) {
        db()->rollBack();
        throw $e;
    }
    removeUploads($unused);
}
