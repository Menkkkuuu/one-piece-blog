<section class="panel narrow">
<h1>Вход в редакцию</h1>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<form method="post" action="/admin.php?action=login">
<input type="hidden" name="csrf" value="<?= $csrf ?>">
<label>Логин<input name="login" required autocomplete="username"></label>
<label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
<button class="button">Войти</button>
</form>
</section>
