<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) { http_response_code(400); exit('Некорректный запрос.'); }
if (!gd_available()) { http_response_code(500); exit('Для работы требуется расширение PHP GD.'); }
$file = $_FILES['image'];
if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 8 * 1024 * 1024) { http_response_code(400); exit('Ошибка загрузки или превышен лимит 8 МБ.'); }
$info = @getimagesize($file['tmp_name']);
if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) { http_response_code(415); exit('Разрешены только корректные JPEG и PNG.'); }
[$w, $h, $type] = $info;
if ($w < 1 || $h < 1 || $w * $h > 24000000) { http_response_code(400); exit('Недопустимые размеры изображения.'); }
$src = $type === IMAGETYPE_JPEG ? @imagecreatefromjpeg($file['tmp_name']) : @imagecreatefrompng($file['tmp_name']);
if (!$src) { http_response_code(400); exit('Не удалось декодировать изображение.'); }
$requested = filter_input(INPUT_POST, 'width', FILTER_VALIDATE_INT);
$targetW = max(100, min(1200, $requested ?: 300));
$targetH = max(1, (int)round($h * $targetW / $w));
$dst = imagecreatetruecolor($targetW, $targetH);
if ($type === IMAGETYPE_PNG) { imagealphablending($dst, false); imagesavealpha($dst, true); $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127); imagefill($dst, 0, 0, $transparent); imagealphablending($dst, true); }
imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $w, $h);
$font = imagecolorallocatealpha($dst, 255, 255, 255, 25);
$shadow = imagecolorallocatealpha($dst, 0, 0, 0, 55);
$label = 'journal.local';
imagestring($dst, 5, max(5, $targetW - imagefontwidth(5) * strlen($label) - 12) + 1, max(5, $targetH - 22) + 1, $label, $shadow);
imagestring($dst, 5, max(5, $targetW - imagefontwidth(5) * strlen($label) - 12), max(5, $targetH - 22), $label, $font);
$filename = bin2hex(random_bytes(12)) . ($type === IMAGETYPE_PNG ? '.png' : '.jpg');
$destination = __DIR__ . '/uploads/' . $filename;
$ok = $type === IMAGETYPE_PNG ? imagepng($dst, $destination) : imagejpeg($dst, $destination, 85);
imagedestroy($src); imagedestroy($dst);
if (!$ok) { http_response_code(500); exit('Не удалось сохранить результат.'); }
header('Location: index.php?done=1&file=' . rawurlencode($filename));
