<?php
require __DIR__ . '/bootstrap.php';
if (!extension_loaded('gd')) { http_response_code(500); exit('GD required'); }
$data = ['Иванов' => 4.5, 'Петров' => 3.8, 'Сидоров' => 5.0, 'Кузнецова' => 4.2, 'Смирнов' => 3.6];
$width = 680; $height = 360; $left = 55; $base = 285; $plotHeight = 230;
$img = imagecreatetruecolor($width, $height); $bg = imagecolorallocate($img, 250, 252, 255); $bar = imagecolorallocate($img, 43, 111, 190); $ink = imagecolorallocate($img, 35, 45, 60); $grid = imagecolorallocate($img, 220, 228, 238);
imagefill($img, 0, 0, $bg);
for ($v = 0; $v <= 5; $v++) { $y = $base - (int)($v / 5 * $plotHeight); imageline($img, $left, $y, 650, $y, $grid); imagestring($img, 2, 28, $y - 7, (string)$v, $ink); }
$i = 0; foreach ($data as $name => $value) { $x = 78 + $i * 120; $barHeight = (int)($value / 5 * $plotHeight); imagefilledrectangle($img, $x, $base - $barHeight, $x + 62, $base, $bar); imagestring($img, 3, $x + 18, $base - $barHeight - 20, number_format($value, 1, '.', ''), $ink); imagestring($img, 2, $x - 4, $base + 10, $name, $ink); $i++; }
header('Content-Type: image/png'); header('Cache-Control: no-store'); imagepng($img); imagedestroy($img);
