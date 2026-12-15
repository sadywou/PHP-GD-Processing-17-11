<?php
require __DIR__ . '/bootstrap.php';
if (!extension_loaded('gd')) { http_response_code(500); exit('GD required'); }
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; $code = '';
for ($i = 0; $i < 5; $i++) { $code .= $chars[random_int(0, strlen($chars) - 1)]; }
$_SESSION['captcha'] = $code;
$img = imagecreatetruecolor(170, 58); $bg = imagecolorallocate($img, 245, 248, 252); $ink = imagecolorallocate($img, 35, 75, 120); $noise = imagecolorallocate($img, 170, 190, 210); imagefill($img, 0, 0, $bg);
for ($i = 0; $i < 7; $i++) { imageline($img, random_int(0,169), random_int(0,57), random_int(0,169), random_int(0,57), $noise); }
for ($i = 0; $i < 35; $i++) { imagesetpixel($img, random_int(0,169), random_int(0,57), $noise); }
imagestring($img, 5, 37, 20, $code, $ink);
header('Content-Type: image/png'); header('Cache-Control: no-store, no-cache, must-revalidate'); imagepng($img); imagedestroy($img);
