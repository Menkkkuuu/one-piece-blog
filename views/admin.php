<section class="panel">
<div class="tools"><h1>Редакция</h1><a class="button" href="/admin.php?action=edit">Новая статья</a>
<form method="post" action="/admin.php?action=logout"><input type="hidden" name="csrf" value="<?= $csrf ?>"><button>Выйти</button></form></div>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<?php foreach ($posts as $row): ?>
<div class="adminrow"><a href="<?= linkTo($row) ?>"><?= h($row['title']) ?></a>
<a href="/admin.php?action=edit&amp;id=<?= $row['id'] ?>">Изменить</a>
<form method="post" class="delete" action="/admin.php?action=delete&amp;id=<?= $row['id'] ?>">
<input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="revision" value="<?= $row['revision'] ?>"><button>Удалить</button></form>
</div>
<?php endforeach ?>
</section>
