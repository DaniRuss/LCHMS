<?php
session_start();

// Check if GD library is loaded
if (!extension_loaded('gd')) {
    die("GD library is not installed.");
}

// Generate a random 4-digit CAPTCHA code
$captchaCode = rand(1000, 9999);
$_SESSION['captcha'] = $captchaCode;  // Store CAPTCHA in session

// Set up CAPTCHA image properties
$width = 120;
$height = 40;
$image = imagecreatetruecolor($width, $height);

// Define colors
$backgroundColor = imagecolorallocate($image, 255, 255, 255);  // White background
$textColor = imagecolorallocate($image, 0, 0, 0);  // Black text

// Fill the background with the background color
imagefilledrectangle($image, 0, 0, $width, $height, $backgroundColor);

// Use a built-in font to add the CAPTCHA code to the image
$fontSize = 5;  // Built-in font size
$textX = 30;    // X position for the text to be centered horizontally
$textY = 10;    // Y position for the text

// Add CAPTCHA text to the image
imagestring($image, $fontSize, $textX, $textY, $captchaCode, $textColor);

// Output the image to the browser
header("Content-Type: image/png");
imagepng($image);
imagedestroy($image);
?>