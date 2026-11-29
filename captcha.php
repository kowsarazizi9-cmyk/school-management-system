<?php
session_start();

// تولید یک کد ۴ رقمی عددی
$captcha_code = rand(1000, 9999);
$_SESSION['captcha_code'] = $captcha_code;

$im = imagecreatetruecolor(120, 40);
$bg = imagecolorallocate($im, 240, 244, 248); 
$text_color = imagecolorallocate($im, 13, 59, 102); 
$line_color = imagecolorallocate($im, 200, 200, 200); 

imagefilledrectangle($im, 0, 0, 120, 40, $bg);

// چند خط نویز ملایم
for($i=0; $i<3; $i++) {
    imageline($im, rand(0,120), rand(0,40), rand(0,120), rand(0,40), $line_color);
}

// نوشتن عدد (فونت بزرگتر برای خوانایی)
imagestring($im, 5, 40, 10, $captcha_code, $text_color);

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Content-type: image/png");
imagepng($im);
imagedestroy($im);
?>