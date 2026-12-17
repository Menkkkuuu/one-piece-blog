# Grand Line — журнал о One Piece

[Открыть опубликованный журнал](https://grandonepiece.42web.io/) · [Статья о пятом гире](https://grandonepiece.42web.io/post.php?slug=gear-5)

Русскоязычный фан-блог о One Piece размещён на InfinityFree. Сайт работает на PHP 8.4 и MySQL. В стартовой базе 16 статей о персонажах, мире и арках One Piece. У каждой статьи есть обложка и галерея из двух иллюстраций.

![Луффи в соломенной шляпе](public_html/assets/art/luffy.jpg)

## Запуск на компьютере

Понадобятся PHP 8.2 или новее с расширениями PDO MySQL, GD, mbstring и работающий сервер MySQL. Для загрузки WebP нужна поддержка этого формата в GD. Проверить расширения можно командой `php -m`. Файлы стилей, шрифты и иллюстрации уже включены в проект.

1. Создайте пустую базу `grandline` в MySQL с кодировкой `utf8mb4`. Выберите эту базу в phpMyAdmin и последовательно импортируйте `database/schema.sql`, затем `database/seed.sql`. Начальные данные импортируются один раз.
2. Скопируйте `config.example.php` в `config.php` в корне проекта. Укажите адрес MySQL, имя базы, имя пользователя и пароль. Для работы сайта нужны права SELECT, INSERT, UPDATE и DELETE на эту базу.
3. Создайте запись редактора по инструкции ниже. Дайте PHP право записывать файлы в `public_html/uploads`.
4. Выполните в корне проекта команду запуска.

```sh
php -d upload_max_filesize=5M -d post_max_size=40M -S 127.0.0.1:8137 -t public_html
```

[Открыть журнал](http://127.0.0.1:8137/) · [Войти в редакцию](http://127.0.0.1:8137/admin.php)

## Учётная запись редактора

Выполните `php tools/create-admin.php editor` в локальном терминале. Введите новый пароль длиной от 12 символов в стандартный ввод и нажмите Enter. Ввод может быть виден на экране. Скопируйте полученный запрос INSERT с хешем в SQL-консоль нужной базы и выполните один раз. Для входа используйте логин `editor` и введённый пароль. Для другой учётной записи замените аргумент `editor` новым логином.

Файл конфигурации и загруженные через редакцию изображения исключены из Git. Храните пароли отдельно от кода и копируйте базу вместе с каталогом загрузок при переносе сайта.

## Развёртывание на InfinityFree

Для домена [grandonepiece.42web.io](https://grandonepiece.42web.io/) публичным каталогом служит `htdocs`. Правила `.htaccess` закрывают прямой доступ к `htdocs/private`, где хранятся конфигурация, PHP-модули и шаблоны. База MySQL работает на отдельном сервере.

1. Создайте аккаунт хостинга и поддомен. В разделе MySQL Databases создайте базу и откройте phpMyAdmin. Для новой установки импортируйте `database/schema.sql`, затем `database/seed.sql` и добавьте редактора по инструкции выше.
2. Локально выполните `python tools/infinityfree.py` из корня проекта с Python 3.9 или новее. Скрипт адаптирует пути и собирает `grand-line-htdocs.zip` без паролей, SQL и пользовательских загрузок.
3. В File Manager откройте `htdocs`, выберите Upload & Unzip и распакуйте архив в текущую папку. Проверьте, что `index.php` лежит прямо в `htdocs`.
4. При первой установке скопируйте `private/config.example.php` в `private/config.php`. Укажите точные значения MySQL Hostname, MySQL Database Name, MySQL Username и MySQL Password из панели InfinityFree. В строке DSN замените также `localhost` на адрес сервера MySQL.
5. Проверьте поиск, галерею и вход на `/admin.php`. При обновлении сохраните `private/config.php`, каталог `uploads` и резервную копию базы. Повторный импорт начальных данных не требуется.

## Устройство приложения

- При локальном запуске корневой каталог сайта — `public_html`, на InfinityFree — `htdocs`. PHP обрабатывает запросы к `index.php`, `post.php` и `admin.php`. При сборке для хостинга скрипт переносит `app` и `views` в `htdocs/private`. SQL-файлы и служебные скрипты остаются на компьютере.
- `app/bootstrap.php` открывает соединение PDO, задаёт заголовки ответа и подключает шаблоны. `app/posts.php` содержит запросы к записям. Значения из форм передаются через параметры SQL.
- На главной доступны параметры `topic`, `q` и `page`. Поиск по подстроке использует LIKE и регистронезависимое сравнение utf8mb4_unicode_ci. Сначала подсчитываются совпадения, затем выбираются шесть строк с нужным смещением. Ссылки на страницы сохраняют фильтры.
- У статьи есть постоянный адрес `/post.php?slug=...`. Таблица `posts` хранит текст, обложку, рубрику, дату и признак показа в баннере. Таблица `post_images` связана с ней внешним ключом и хранит пути и порядок фотографий. Файлы лежат на диске.
- В `users` хранится хеш пароля. PHP проверяет его функцией `password_verify` и открывает сессию. Изменяющие запросы требуют авторизации и CSRF-токена. Текст статьи при выводе экранируется.
- `app/images.php` проверяет тип и размеры, загружает файлы по одному, уменьшает длинную сторону до 1800 пикселей, накладывает полупрозрачную надпись GRAND LINE и сохраняет JPEG под случайным именем. Допустимы JPEG, PNG и WebP до 5 МБ и 10 Мп, от 120 пикселей по каждой стороне, с пропорциями до 12:1.
- `app/editor.php` сохраняет статью и галерею в одной транзакции. При ошибке удаляются новые файлы. При успешной замене или удалении очищаются прежние загрузки. Номер редакции помогает обнаружить конфликт правок из двух вкладок.
- Папка `views` содержит HTML-шаблоны. JavaScript переключает баннер, открывает галерею, показывает предпросмотр загрузок и запрашивает подтверждение удаления.

## Материалы

Тексты созданы для учебного фан-журнала. Обложка «Пятый гир» сохранена из первой версии блога. Остальные изображения подобраны из открытых интернет-источников. Ссылки на них приведены ниже. One Piece — произведение Эйитиро Оды. Шрифты Manrope и Oswald распространяются по SIL Open Font License, файлы лицензий находятся в `public_html/assets/fonts`.

### Источники изображений

- [chopper.jpg](<https://cdn.wallpapersafari.com/83/75/CqgWXU.jpg>)
- [crew.jpg](<https://www.denofgeek.com/wp-content/uploads/2020/07/One-Piece-Full-Cast-Header-Image.jpg?fit=2560%2C1440>)
- [egghead.jpg](<https://static.promediateknologi.id/crop/0x0%3A0x0/0x0/webp/photo/p2/74/2024/08/06/1348730-2960851601.png>)
- [fruit.jpg](<https://staticg.sportskeeda.com/editor/2024/10/b6411-17284801385577-1920.jpg>)
- [haki.jpg](<https://images.everyeye.it/img-notizie/one-piece-1010-scontro-conquistatori-mare-v3-510564-1280x720.webp>)
- [luffy.jpg](<https://images3.alphacoders.com/134/1347131.png>)
- [marineford.jpg](<https://gamek.mediacdn.vn/133514250583805952/2020/4/10/photo-1-15865316831111027856332.jpg>)
- [merry.jpg](<https://images5.alphacoders.com/132/1329624.png>)
- [nami.jpg](<https://fwmedia.fandomwire.com/wp-content/uploads/2024/04/09140241/nami-drawing-map.jpg>)
- [pose.jpg](<https://staticg.sportskeeda.com/editor/2025/07/b71ca-17516449710833-1920.jpg>)
- [robin.jpg](<https://www.cultture.com/pics/2024/11/10-highlights-to-expect-in-the-return-of-this-iconic-one-piece-saga-0.webp>)
- [sanji.jpg](<https://cdn.sweezy-wallpapers.com/wallpapers/74a79b3b-fc85-4b77-a560-492f0f22991a/sanji-kitchen-cooking-anime-desktop-wallpaper-variant_2k.jpg>)
- [shanks.jpg](<https://cdn.sweezy-wallpapers.com/wallpapers/b93d4968-b632-40f9-829f-03f32ef67a7f/red-haired-shanks-one-piece-emperor-haki-intensity-desktop-wallpaper-5k-variant_2k.jpg>)
- [sky.jpg](<https://wallpapers.com/images/file/skypiea-3840-x-2160-wallpaper-xx8vgo45qj4yum1c.jpg>)
- [treasure.jpg](<https://serieously.ouest-france.fr/app/uploads/2022/06/one-piece-tresor.jpg>)
- [wano.jpg](<https://video.squarespace-cdn.com/content/v1/5fe4caeadae61a2f19719512/f30ba9a8-543e-4895-b0c2-cea6ec3e1d02/thumbnail>)
- [zoro.jpg](<https://wallpapers-clan.com/wp-content/uploads/2025/06/zoro-green-flame-sword-strike-epic-anime-style-desktop-wallpaper-preview.jpg>)
