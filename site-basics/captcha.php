<?php
session_start();

if (!function_exists('imagecreatetruecolor')) {
    http_response_code(500);
    exit('GD extension not found');
}

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$length = random_int(5, 6);

$code = '';
$maxIndex = strlen($chars) - 1;
for ($i = 0; $i < $length; $i++) {
    $code .= $chars[random_int(0, $maxIndex)];
}

$_SESSION['captcha_code'] = $code;

$fontCandidates = [
    'C:\Windows\Fonts\arialbd.ttf',
    'C:\Windows\Fonts\arial.ttf',
    'C:\Windows\Fonts\verdana.ttf',
    'C:\Windows\Fonts\tahoma.ttf',
    'C:\Windows\Fonts\calibri.ttf',
    'C:/Windows/Fonts/arial.ttf'
];

$font = null;
foreach ($fontCandidates as $candidate) {
    if (is_file($candidate)) {
        $font = $candidate;
        break;
    }
}

if ($font === null) {
    http_response_code(500);
    exit('Font not found');
}

$width = 340;
$height = 100;

$image = imagecreatetruecolor($width, $height);
$bg = imagecolorallocate($image, 235, 235, 235);
imagefilledrectangle($image, 0, 0, $width, $height, $bg);

if (is_file(__DIR__ . '/noise.jpg')) {
    $noise = imagecreatefromjpeg(__DIR__ . '/noise.jpg');
    if ($noise !== false) {
        $noiseWidth = imagesx($noise);
        $noiseHeight = imagesy($noise);
        imagecopyresampled(
            $image, $noise, 0, 0, 0, 0,
            $width, $height, $noiseWidth, $noiseHeight
        );
        imagedestroy($noise);
    }
}

$spacing = 40;
$approxCharWidth = 20;
$startX = max(10, (int) (($width - (($length - 1) * $spacing + $approxCharWidth)) / 2));

for ($i = 0; $i < $length; $i++) {
    $size = random_int(18, 30);
    $x = $startX + $i * $spacing;
    $y = random_int(50, 65);
    $angle = random_int(-15, 15);

    $r = random_int(0, 100);
    $g = random_int(0, 100);
    $b = random_int(0, 100);
    $color = imagecolorallocate($image, $r, $g, $b);

    imagettftext($image, $size, $angle, $x, $y, $color, $font, $code[$i]);
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

imagejpeg($image, null, 90);
imagedestroy($image);
