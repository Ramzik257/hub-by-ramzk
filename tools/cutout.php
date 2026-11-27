<?php

declare(strict_types=1);

/**
 * Rough chroma cutout for studio-like solid backgrounds -> PNG with alpha.
 * Usage: php cutout.php input.jpg output.png [tolerance]
 */

if ($argc < 3) {
    fwrite(STDERR, "Usage: php cutout.php input output.png [tolerance]\n");
    exit(1);
}

$srcPath = $argv[1];
$dstPath = $argv[2];
$tolerance = isset($argv[3]) ? (int) $argv[3] : 42;

$src = @imagecreatefromstring((string) file_get_contents($srcPath));
if (!$src) {
    fwrite(STDERR, "Cannot read image\n");
    exit(1);
}

$w = imagesx($src);
$h = imagesy($src);
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $w, $h, $transparent);

// Sample corners to estimate background color
$samples = [
    imagecolorat($src, 2, 2),
    imagecolorat($src, $w - 3, 2),
    imagecolorat($src, 2, $h - 3),
    imagecolorat($src, $w - 3, $h - 3),
    imagecolorat($src, (int) ($w / 2), 2),
    imagecolorat($src, 2, (int) ($h / 2)),
];

$rs = $gs = $bs = 0;
foreach ($samples as $c) {
    $rs += ($c >> 16) & 0xFF;
    $gs += ($c >> 8) & 0xFF;
    $bs += $c & 0xFF;
}
$br = (int) round($rs / count($samples));
$bg = (int) round($gs / count($samples));
$bb = (int) round($bs / count($samples));

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $c = imagecolorat($src, $x, $y);
        $r = ($c >> 16) & 0xFF;
        $g = ($c >> 8) & 0xFF;
        $b = $c & 0xFF;

        $dist = abs($r - $br) + abs($g - $bg) + abs($b - $bb);

        // Also kill near-black/near-grey studio floors for dark renders
        $luma = (int) (0.2126 * $r + 0.7152 * $g + 0.0722 * $b);
        $nearFlat = abs($r - $g) < 12 && abs($g - $b) < 12 && abs($r - $b) < 12;

        $alpha = 0;
        if ($dist <= $tolerance) {
            $alpha = 127;
        } elseif ($dist <= $tolerance * 1.7) {
            $alpha = (int) min(127, (($dist - $tolerance) / max(1, $tolerance * 0.7)) * 90);
            $alpha = 127 - $alpha;
        }

        // Soft edge cleanup for dark vignette backgrounds
        if ($alpha < 40 && $nearFlat && $luma < 55) {
            $alpha = 127;
        }

        $col = imagecolorallocatealpha($dst, $r, $g, $b, $alpha);
        imagesetpixel($dst, $x, $y, $col);
    }
}

imagepng($dst, $dstPath);
imagedestroy($src);
imagedestroy($dst);

echo "Saved {$dstPath}\n";
