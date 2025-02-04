<?php
// Create a simple default avatar image
$width = 200;
$height = 200;
$image = imagecreatetruecolor($width, $height);

// Set background color (light gray)
$bg_color = imagecolorallocate($image, 240, 240, 240);
imagefill($image, 0, 0, $bg_color);

// Set circle color (green - EcoForces theme)
$circle_color = imagecolorallocate($image, 76, 175, 80); // #4CAF50
$text_color = imagecolorallocate($image, 255, 255, 255);

// Draw a circle for the avatar
$center_x = $width / 2;
$center_y = $height / 2;
$radius = min($width, $height) * 0.4;
imagefilledellipse($image, $center_x, $center_y, $radius * 2, $radius * 2, $circle_color);

// Add a simple user icon or text
$text = "User";
$font_size = 5; // Built-in font size
$text_width = imagefontwidth($font_size) * strlen($text);
$text_height = imagefontheight($font_size);
$text_x = $center_x - ($text_width / 2);
$text_y = $center_y - ($text_height / 2);
imagestring($image, $font_size, $text_x, $text_y, $text, $text_color);

// Save the image
$output_path = '../medias/default-avatar.png';
imagepng($image, $output_path);
imagedestroy($image);

echo "Default avatar created at: " . $output_path;
?>
Update on 2024-12-05 15:49:40
Update on 2025-01-14 17:03:25
Update on 2025-02-04 12:04:35
