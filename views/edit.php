<section class="panel">
<a class="back" href="/admin.php">Все статьи</a>
<h1><?= $id ? 'Редактирование' : 'Новая статья' ?></h1>
<?php if ($error): ?><p role="alert"><?= h($error) ?> Выберите загружаемые файлы заново.</p><?php endif ?>
<form enctype="multipart/form-data" method="post">
<input type="hidden" name="csrf" value="<?= $csrf ?>">
<input type="hidden" name="revision" value="<?= (int)$post['revision'] ?>">
<label>Заголовок<input name="title" value="<?= h($post['title']) ?>" maxlength="150" required></label>
<label>Рубрика<select name="topic"><?php foreach (TOPICS as $key => $label): ?>
<option value="<?= $key ?>" <?= $post['topic'] === $key ? 'selected' : '' ?>><?= $label ?></option><?php endforeach ?></select></label>
<label>Текст статьи<textarea rows="13" name="body" maxlength="30000" required><?= h($post['body']) ?></textarea></label>
<p>JPEG, PNG или WebP до 5 МБ и 10 Мп. Водяной знак GRAND LINE появится после сохранения.</p>
<?php if ($id): ?><img class="thumb" src="<?= h(imageUrl($post['cover'])) ?>" alt="Текущая обложка"><?php endif ?>
<label><?= $id ? 'Заменить обложку' : 'Обложка' ?><input type="file" name="cover" accept="image/png,image/jpeg,image/webp" <?= $id ? '' : 'required' ?>></label>
<div class="previews"></div>
<div class="previews"><?php foreach ($images as $image): ?>
<label><img class="thumb" src="<?= h(imageUrl($image['path'])) ?>" alt="Фотография галереи"><input type="checkbox" name="remove[]" value="<?= $image['id'] ?>"> Убрать</label>
<?php endforeach ?></div>
<label>Галерея · от 1 до 6 изображений<input type="file" name="gallery[]" accept="image/png,image/jpeg,image/webp" multiple <?= $id ? '' : 'required' ?>></label>
<div class="previews"></div>
<button class="button"><?= $id ? 'Сохранить' : 'Опубликовать' ?></button>
</form></section>
