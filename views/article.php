<article class="article">
<a class="back" href="/?topic=<?= $topic ?>"><?= TOPICS[$topic] ?></a>
<h1><?= h($post['title']) ?></h1>
<div class="meta"><?= dateLabel($post['published_at']) ?> <i></i> <?= readTime($post['body']) ?> мин чтения</div>
<img class="cover" src="<?= h(imageUrl($post['cover'])) ?>" alt="<?= h($post['title']) ?>">
<div class="prose"><?php foreach (preg_split('/\R\s*\R/u', $post['body']) as $paragraph): ?>
<p><?= nl2br(h($paragraph)) ?></p>
<?php endforeach ?></div>
<h2>Галерея</h2>
<div class="gallery">
<?php foreach ($images as $i => $img): ?>
<button aria-label="Увеличить изображение <?= $i+1 ?>"><img src="<?= h(imageUrl($img['path'])) ?>" alt="<?= h($img['caption'] ?: 'Иллюстрация ' . ($i+1)) ?>"></button>
<?php endforeach ?>
</div>
<dialog aria-label="Просмотр галереи">
<button class="close" aria-label="Закрыть">×</button><img alt="">
<div class="controls"><button aria-label="Назад" data-step="-1">‹</button><span></span><button aria-label="Далее" data-step="1">›</button></div>
</dialog>
<div class="neighbors">
<?php foreach (['Ранее'=>$older,'Далее'=>$newer] as $label=>$neighbor): ?>
<?php if ($neighbor): ?><a href="<?= linkTo($neighbor) ?>"><small><?= $label ?></small><?= h($neighbor['title']) ?></a><?php endif ?>
<?php endforeach ?>
</div></article>
