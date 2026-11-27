<?php

declare(strict_types=1);

if ($argc < 3) {
    fwrite(STDERR, "Usage: php cutout_magenta.php input output.png\n");
    exit(1);
}

$src = @imagecreatefromstring((string) file_get_contents($argv[1]));
if (!$src) {
    exit(1);
}

$w = imagesx($src);
$h = imagesy($src);
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$clear = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $w, $h, $clear);

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $c = imagecolorat($src, $x, $y);
        $r = ($c >> 16) & 0xFF;
        $g = ($c >> 8) & 0xFF;
        $b = $c & 0xFF;

        // Magenta / hot pink chroma
        $isMagenta = ($r > 180 && $b > 180 && $g < 120) || ($r > 220 && $b > 140 && $g < 160 && $r - $g > 60);

        // Near-flat grey/black leftovers
        $flat = abs($r - $g) < 10 && abs($g - $b) < 10;
        $luma = (int) (0.2126 * $r + 0.7152 * $g + 0.0722 * $b);
        $isStudio = $flat && $luma > 30 && $luma < 210 && !($r > 160 && $g > 140 && $b < 120);

        if ($isMagenta) {
            $a = 127;
        } elseif ($r > 160 && $b > 140 && $g < 150 && ($r + $b - 2 * $g) > 80) {
            $a = 90;
        } else {
            $a = 0;
        }

        $col = imagecolorallocatealpha($dst, $r, $g, $b, $a);
        imagesetpixel($dst, $x, $y, $col);
    }
}

imagepng($dst, $argv[2]);
echo "Saved {$argv[2]}\n";
