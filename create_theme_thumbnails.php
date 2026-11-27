<?php

$targetDir = __DIR__ . '/public/assets/img/themes';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$themes = [
    [
        'file' => 'elegant-gold.jpg',
        'title' => 'ELEGANT GOLD',
        'subtitle' => 'Exclusive Wedding Theme',
        'bg1' => [253, 248, 240],
        'bg2' => [201, 164, 92],
        'accent' => [168, 138, 66],
        'text' => [26, 26, 26],
    ],
    [
        'file' => 'minimalist-white.jpg',
        'title' => 'MINIMALIST WHITE',
        'subtitle' => 'Clean & Modern Aesthetic',
        'bg1' => [255, 255, 255],
        'bg2' => [235, 240, 245],
        'accent' => [13, 148, 136],
        'text' => [30, 41, 59],
    ],
    [
        'file' => 'rustic-garden.jpg',
        'title' => 'RUSTIC GARDEN',
        'subtitle' => 'Natural & Warm Atmosphere',
        'bg1' => [245, 240, 230],
        'bg2' => [143, 118, 90],
        'accent' => [101, 67, 33],
        'text' => [44, 34, 23],
    ],
    [
        'file' => 'modern-geometric.jpg',
        'title' => 'MODERN GEOMETRIC',
        'subtitle' => 'Bold Shapes & Style',
        'bg1' => [30, 41, 59],
        'bg2' => [71, 85, 105],
        'accent' => [245, 158, 11],
        'text' => [255, 255, 255],
    ],
    [
        'file' => 'traditional-javanese.jpg',
        'title' => 'TRADITIONAL JAVANESE',
        'subtitle' => 'Heritage & Culture',
        'bg1' => [61, 38, 19],
        'bg2' => [140, 94, 48],
        'accent' => [212, 175, 55],
        'text' => [250, 243, 224],
    ],
    [
        'file' => 'floral-romance.jpg',
        'title' => 'FLORAL ROMANCE',
        'subtitle' => 'Soft & Botanical Flowers',
        'bg1' => [253, 242, 248],
        'bg2' => [244, 114, 182],
        'accent' => [190, 24, 93],
        'text' => [131, 24, 67],
    ],
    [
        'file' => 'navy-elegance.jpg',
        'title' => 'NAVY ELEGANCE',
        'subtitle' => 'Luxury Royal Blue',
        'bg1' => [15, 23, 42],
        'bg2' => [30, 58, 138],
        'accent' => [234, 179, 8],
        'text' => [248, 250, 252],
    ],
    [
        'file' => 'sage-green.jpg',
        'title' => 'SAGE GREEN',
        'subtitle' => 'Fresh & Calming Tone',
        'bg1' => [240, 247, 244],
        'bg2' => [132, 169, 140],
        'accent' => [82, 121, 111],
        'text' => [47, 62, 70],
    ],
];

foreach ($themes as $t) {
    $width = 600;
    $height = 760;
    $im = imagecreatetruecolor($width, $height);
    
    // Enable antialiasing
    imagealphablending($im, true);
    
    // Draw gradient background
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = (int)($t['bg1'][0] * (1 - $ratio) + $t['bg2'][0] * $ratio);
        $g = (int)($t['bg1'][1] * (1 - $ratio) + $t['bg2'][1] * $ratio);
        $b = (int)($t['bg1'][2] * (1 - $ratio) + $t['bg2'][2] * $ratio);
        $col = imagecolorallocate($im, $r, $g, $b);
        imageline($im, 0, $y, $width, $y, $col);
    }
    
    // Decorative Frame
    $accentCol = imagecolorallocate($im, $t['accent'][0], $t['accent'][1], $t['accent'][2]);
    $textCol = imagecolorallocate($im, $t['text'][0], $t['text'][1], $t['text'][2]);
    
    // Inner border
    imagesetthickness($im, 3);
    imagerectangle($im, 30, 30, $width - 30, $height - 30, $accentCol);
    imagerectangle($im, 40, 40, $width - 40, $height - 40, $accentCol);
    
    // Decorative Center Card Panel
    $cardBg = imagecolorallocatealpha($im, 255, 255, 255, 30);
    imagefilledrectangle($im, 70, 220, $width - 70, $height - 220, $cardBg);
    imagerectangle($im, 70, 220, $width - 70, $height - 220, $accentCol);
    
    // Header Heart Icon representation (draw arcs/circle)
    imagefilledellipse($im, (int)($width / 2) - 15, 280, 40, 40, $accentCol);
    imagefilledellipse($im, (int)($width / 2) + 15, 280, 40, 40, $accentCol);
    
    $points = [
        (int)($width / 2) - 33, 290,
        (int)($width / 2) + 33, 290,
        (int)($width / 2), 335
    ];
    imagefilledpolygon($im, $points, $accentCol);
    
    // Text labels using built-in font
    $fontTitle = 5;
    $fontSub = 3;
    
    $titleX = (int)(($width - (strlen($t['title']) * imagefontwidth($fontTitle))) / 2);
    imagestring($im, $fontTitle, $titleX, 380, $t['title'], $textCol);
    
    $subX = (int)(($width - (strlen($t['subtitle']) * imagefontwidth($fontSub))) / 2);
    imagestring($im, $fontSub, $subX, 420, $t['subtitle'], $accentCol);

    $weddingText = "~ Wedding Invitation ~";
    $wedX = (int)(($width - (strlen($weddingText) * imagefontwidth(4))) / 2);
    imagestring($im, 4, $wedX, 460, $weddingText, $textCol);

    // Save image
    $filePath = $targetDir . '/' . $t['file'];
    imagejpeg($im, $filePath, 90);
    imagedestroy($im);
    echo "Generated: " . $filePath . "\n";
}
