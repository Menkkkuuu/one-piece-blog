<?php if ($featured): ?>
<section class="hero" aria-label="Выбор редакции">
<?php foreach ($featured as $i => $story): ?>
<article class="slide" data-slug="<?= h($story['slug']) ?>" <?= $i ? 'hidden' : '' ?>>
<img src="<?= h(imageUrl($story['cover'])) ?>" alt="" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
<div class="intro">
<div class="kicker"><span>★</span> Выбор редакции</div>
<h1><?= h($story['title']) ?></h1>
<p><?= h(excerpt($story['body'])) ?></p>
<a class="button" href="<?= linkTo($story) ?>">Читать статью <svg viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
</div>
</article>
<?php endforeach ?>
<?php if (count($featured)>1): ?>
<div class="dots"><?php foreach ($featured as $i => $story): ?>
<button aria-label="Статья <?= $i+1 ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>"></button>
<?php endforeach ?></div>
<div class="controls"><button aria-label="Предыдущая статья" data-step="-1">‹</button><button aria-label="Следующая статья" data-step="1">›</button></div>
<?php endif ?>
</section>
<?php endif ?>
<section class="feed">
<div class="heading"><h2><?= $search !== '' ? 'Поиск по запросу «' . h($search) . '»' : (TOPICS[$topic] ?? 'Свежие статьи') ?></h2>
<?php if ($search !== ''): ?><a class="back" href="<?= $topic ? '/?topic=' . h($topic) : '/' ?>">Сбросить поиск</a>
<?php else: ?><span>Страница <?= $page ?> из <?= $pages ?></span><?php endif ?></div>
<?php if (!$posts): ?><p>Статей пока нет. Попробуйте другую рубрику или запрос.</p><?php endif ?>
<div class="cards">
<?php foreach ($posts as $index => $item): ?>
<a class="card" href="<?= linkTo($item) ?>">
<div class="picture"><img src="<?= h(imageUrl($item['cover'])) ?>" alt="" <?= $index>2 ? 'loading="lazy"' : '' ?>><span class="tag <?= $item['topic'] ?>"><?= TOPICS[$item['topic']] ?></span></div>
<div class="meta"><?= dateLabel($item['published_at']) ?> <i></i> <?= readTime($item['body']) ?> мин чтения</div>
<h3><?= h($item['title']) ?></h3>
<p><?= h(excerpt($item['body'])) ?></p>
</a>
<?php endforeach ?>
</div>
<?php if ($pages > 1): ?>
<nav class="pagination" aria-label="Страницы журнала">
<?php for ($n=1; $n<=$pages; $n++): ?>
<a href="/?<?= h(http_build_query(array_filter(['page'=>$n,'q'=>$search,'topic'=>$topic], fn($v)=>$v!==''))) ?>" <?= $page===$n ? 'aria-current="page"' : '' ?>><?= $n ?></a>
<?php endfor ?>
</nav>
<?php endif ?>
</section>
