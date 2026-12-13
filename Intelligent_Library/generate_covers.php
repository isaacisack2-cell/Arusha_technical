<?php
require 'config/db.php';

if (!extension_loaded('gd')) {
    die("❌ PHP GD extension haijawashwa mwanangu. Washa 'extension=gd' kwenye php.ini kwanza.\n");
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$stmt = $pdo->query("SELECT id, title, author, target_program, category_tag, cover_image FROM books ORDER BY id ASC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($books)) {
    die("⚠️ Hakuna vitabu kwenye table ya 'books'. Run smart_library_seed.sql kwanza.\n");
}

$programPalettes = [
    'ICT'        => ['bg' => [15, 23, 42], 'accent' => [56, 189, 248], 'badge' => [30, 58, 138]],
    'Civil'      => ['bg' => [28, 25, 23], 'accent' => [251, 146, 60], 'badge' => [124, 45, 18]],
    'Electrical' => ['bg' => [20, 24, 38], 'accent' => [250, 204, 21], 'badge' => [113, 63, 18]],
    'Business'   => ['bg' => [12, 30, 27], 'accent' => [16, 185, 129], 'badge' => [6, 78, 59]],
];

$defaultPalette = ['bg' => [15, 23, 42], 'accent' => [168, 85, 247], 'badge' => [88, 28, 135]];

$fontCandidates = [
    'C:/Windows/Fonts/arialbd.ttf',
    'C:/Windows/Fonts/segoeuib.ttf',
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
];

$ttfFont = null;
foreach ($fontCandidates as $candidate) {
    if (is_file($candidate)) {
        $ttfFont = $candidate;
        break;
    }
}

function wrapTextLines(string $text, int $maxChars): array {
    $wrapped = wordwrap($text, $maxChars, "\n", true);
    return explode("\n", $wrapped);
}

function hasValidExistingImage(string $filePath): bool {
    if (!is_file($filePath) || filesize($filePath) === 0) {
        return false;
    }
    $imageInfo = @getimagesize($filePath);
    return $imageInfo !== false;
}

$skippedExisting = 0;
$generatedMissing = 0;
$failedCount = 0;

foreach ($books as $book) {
    $fileName = basename($book['cover_image']);
    if ($fileName === '' || $fileName === '.' || $fileName === '..') {
        $fileName = 'book_' . (int)$book['id'] . '.jpg';
    }

    $targetPath = $uploadDir . '/' . $fileName;

    // 1. Kama picha tayari ipo na ni halali, ruka (usifute wala kuibadilisha)
    if (hasValidExistingImage($targetPath)) {
        $skippedExisting++;
        continue;
    }

    // 2. Kama picha haipo au imeharibika, chora cover mpya kwa GD
    $width = 600;
    $height = 800;

    $img = imagecreatetruecolor($width, $height);
    imageantialias($img, true);

    $palette = $programPalettes[$book['target_program']] ?? $defaultPalette;

    $bgColor     = imagecolorallocate($img, $palette['bg'][0], $palette['bg'][1], $palette['bg'][2]);
    $accentColor = imagecolorallocate($img, $palette['accent'][0], $palette['accent'][1], $palette['accent'][2]);
    $badgeColor  = imagecolorallocate($img, $palette['badge'][0], $palette['badge'][1], $palette['badge'][2]);
    $white       = imagecolorallocate($img, 248, 250, 252);
    $muted       = imagecolorallocate($img, 148, 163, 184);
    $borderCol   = imagecolorallocate($img, 51, 65, 85);

    imagefilledrectangle($img, 0, 0, $width, $height, $bgColor);
    imagefilledrectangle($img, 0, 0, $width, 18, $accentColor);
    imagerectangle($img, 30, 40, $width - 30, $height - 40, $borderCol);

    $badgeLabel = strtoupper($book['target_program'] . ' • ' . $book['category_tag']);
    imagefilledrectangle($img, 55, 75, $width - 55, 125, $badgeColor);

    if ($ttfFont !== null) {
        imagettftext($img, 15, 0, 75, 108, $accentColor, $ttfFont, $badgeLabel);

        $titleLines = wrapTextLines($book['title'], 22);
        $yTitle = 220;
        foreach (array_slice($titleLines, 0, 6) as $line) {
            imagettftext($img, 28, 0, 55, $yTitle, $white, $ttfFont, $line);
            $yTitle += 46;
        }

        $yLine = max($yTitle + 20, 520);
        imagefilledrectangle($img, 55, $yLine, 210, $yLine + 6, $accentColor);

        $authorLines = wrapTextLines("By " . $book['author'], 34);
        $yAuthor = $yLine + 50;
        foreach (array_slice($authorLines, 0, 3) as $aLine) {
            imagettftext($img, 18, 0, 55, $yAuthor, $muted, $ttfFont, $aLine);
            $yAuthor += 30;
        }

        imagettftext($img, 14, 0, 55, $height - 65, $accentColor, $ttfFont, "SMARTLIB AI • AUTO COVER");
    } else {
        imagestring($img, 5, 65, 92, $badgeLabel, $accentColor);

        $titleLines = wrapTextLines($book['title'], 32);
        $yTitle = 230;
        foreach (array_slice($titleLines, 0, 7) as $line) {
            imagestring($img, 5, 55, $yTitle, $line, $white);
            $yTitle += 28;
        }

        $yLine = max($yTitle + 25, 500);
        imagefilledrectangle($img, 55, $yLine, 220, $yLine + 5, $accentColor);

        $authorLines = wrapTextLines("Author: " . $book['author'], 45);
        $yAuthor = $yLine + 35;
        foreach (array_slice($authorLines, 0, 3) as $aLine) {
            imagestring($img, 4, 55, $yAuthor, $aLine, $muted);
            $yAuthor += 22;
        }

        imagestring($img, 3, 55, $height - 65, "SMARTLIB AI • AUTO COVER", $accentColor);
    }

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $saved = false;

    if ($ext === 'png') {
        $saved = imagepng($img, $targetPath, 6);
    } else {
        $saved = imagejpeg($img, $targetPath, 88);
    }

    imagedestroy($img);

    if ($saved) {
        $generatedMissing++;
    } else {
        $failedCount++;
    }
}

echo "📊 Ripoti ya Covers:\n";
echo " - Zilizokuwepo tayari (hazikuguswa): {$skippedExisting}\n";
echo " - Zilizotengenezwa kwa vitabu vilivyokosa picha: {$generatedMissing}\n";
echo " - Zilizoshindwa: {$failedCount}\n";