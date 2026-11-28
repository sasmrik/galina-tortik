<?php
// /includes/images.php: безопасное сохранение загруженного фото
function save_uploaded_image(array $file, int $maxBytes = 8388608, int $maxSide = 1000): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Не удалось загрузить файл.');
    if ($file['size'] > $maxBytes) throw new RuntimeException('Файл слишком большой.');
    if (!is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Некорректная загрузка.');
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        throw new RuntimeException('Допустимы только JPG, PNG и WEBP.');
    }
    if ($info[0] * $info[1] > 25000000) throw new RuntimeException('Слишком большое разрешение фото.');
    $img = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($file['tmp_name']),
        IMAGETYPE_PNG  => @imagecreatefrompng($file['tmp_name']),
        default        => @imagecreatefromwebp($file['tmp_name']),
    };
    if (!$img) throw new RuntimeException('Не удалось прочитать фото.');
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $o = @exif_read_data($file['tmp_name'])['Orientation'] ?? 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($angle && ($rot = imagerotate($img, $angle, 0))) { imagedestroy($img); $img = $rot; }
    }
    $w = imagesx($img); $h = imagesy($img);
    if ($w > $maxSide || $h > $maxSide) {
        $k = $maxSide / max($w, $h);
        $nw = (int)round($w * $k); $nh = (int)round($h * $k);
        $n = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($n, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img); $img = $n;
    }
    $dir = __DIR__ . '/../uploads/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $webp = function_exists('imagewebp');
    $name = bin2hex(random_bytes(8)) . ($webp ? '.webp' : '.jpg');
    $ok = $webp ? imagewebp($img, $dir . $name, 85) : imagejpeg($img, $dir . $name, 85);
    imagedestroy($img);
    if (!$ok) throw new RuntimeException('Не удалось сохранить фото.');
    return 'uploads/' . $name;
}

function delete_uploaded_image(?string $path): void {
    if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..')) {
        $f = __DIR__ . '/../' . $path;
        if (is_file($f)) @unlink($f);
    }
}