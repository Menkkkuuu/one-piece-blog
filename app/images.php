<?php
declare(strict_types=1);

const UPLOADS = ROOT . '/public_html/uploads/';
const MAX_GALLERY = 6;

function processImage(string $source, string $destination): void
{
    $info = @getimagesize($source);
    if (!$info || $info[0] * $info[1] > 10000000 || min($info[0], $info[1]) < 120
        || max($info[0], $info[1]) > 12 * min($info[0], $info[1])) {
        throw new DomainException('Нужно изображение до 10 Мп, каждая сторона от 120 пикселей, пропорции до 12:1.');
    }
    $input = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
        IMAGETYPE_PNG => @imagecreatefrompng($source),
        IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') && !empty(gd_info()['WebP Support'])
            ? @imagecreatefromwebp($source) : false,
        default => false,
    };
    if (!$input) {
        throw new DomainException('Поддерживаются корректные файлы JPEG, PNG и WebP.');
    }
    $scale = min(1, 1800 / max($info[0], $info[1]));
    $w = max(1, (int)round($info[0] * $scale));
    $height = max(1, (int)round($info[1] * $scale));
    $out = imagecreatetruecolor($w, $height);
    imagefill($out, 0, 0, imagecolorallocate($out, 16, 25, 39));
    imagecopyresampled($out, $input, 0, 0, 0, 0, $w, $height, $info[0], $info[1]);
    unset($input);

    // Сначала рендерим надпись крупно, затем масштабируем под размер кадра.
    $mark = imagecreatetruecolor(122, 26);
    imagefill($mark, 0, 0, imagecolorallocate($mark, 7, 16, 29));
    imagestring($mark, 5, 16, 5, 'GRAND LINE', imagecolorallocate($mark, 255, 246, 220));
    $markWidth = min($w - 8, max(88, min((int)($w * .15), (int)($height * .65))));
    $markHeight = (int)round($markWidth * 26 / 122);
    $small = imagescale($mark, $markWidth, $markHeight);
    $margin = min((int)($w * .02), (int)($height * .04));
    imagecopymerge($out, $small, $w - $markWidth - $margin, $height - $markHeight - $margin,
        0, 0, $markWidth, $markHeight, 72);
    if (!@imagejpeg($out, $destination, 87) || !is_file($destination) || !filesize($destination)) {
        throw new RuntimeException('Не удалось записать изображение.');
    }
}

function storeUpload(array $file, array &$created): string
{
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] > 5 * 1024 * 1024) {
        throw new DomainException('Ошибка загрузки. Допустимый размер каждого файла — до 5 МБ.');
    }
    $name = bin2hex(random_bytes(16)) . '.jpg';
    $created[] = 'uploads/' . $name;
    processImage($file['tmp_name'], UPLOADS . $name);
    return 'uploads/' . $name;
}

function removeUploads(array $paths): void
{
    foreach (array_unique($paths) as $path) {
        if (preg_match('~^uploads/[0-9a-f]{32}\.jpg$~D', $path)) {
            $file = ROOT . '/public_html/' . $path;
            if (is_file($file) && !@unlink($file)) {
                error_log('Не удалось удалить файл ' . $path);
            }
        }
    }
}
