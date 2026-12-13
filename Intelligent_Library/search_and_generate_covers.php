<?php
require 'config/db.php';

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$stmt = $pdo->query("SELECT id, title, author, target_program, category_tag, cover_image FROM books ORDER BY id ASC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($books)) {
    die("No books found in the 'books' table.\n");
}

function hasValidImage(string $path): bool {
    if (!is_file($path) || filesize($path) < 500) {
        return false;
    }
    return @getimagesize($path) !== false;
}

function httpGetJson(string $url): ?array {
    $ctx = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => 10,
            'header'  => "User-Agent: SmartLibAI/1.0\r\n"
        ]
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        return null;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : null;
}

function downloadCoverFromOpenLibrary(string $title, string $destPath): bool {
    $queryUrl = 'https://openlibrary.org/search.json?title=' . urlencode($title) . '&limit=1';
    $data = httpGetJson($queryUrl);
    if (!$data || empty($data['docs'][0]['cover_i'])) {
        return false;
    }

    $coverId = (int)$data['docs'][0]['cover_i'];
    $coverUrl = "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg";

    $ctx = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => 12,
            'header'  => "User-Agent: SmartLibAI/1.0\r\n"
        ]
    ]);
    $bytes = @file_get_contents($coverUrl, false, $ctx);
    if ($bytes === false || strlen($bytes) < 500) {
        return false;
    }

    file_put_contents($destPath, $bytes);
    if (!hasValidImage($destPath)) {
        @unlink($destPath);
        return false;
    }
    return true;
}

function generateGdFallbackCover(array $book, string $destPath): bool {
    if (!extension_loaded('gd')) {
        return false;
    }

    $palettes = [
        'ICT'        => [[15, 23, 42], [56, 189, 248], [30, 58, 138]],
        'Civil'      => [[28, 25, 23], [251, 146, 60], [124, 45, 18]],
        'Electrical' => [[20, 24, 38], [250, 204, 21], [113, 63, 18]],
        'Business'   => [[12, 30, 27], [16, 185, 129], [6, 78, 59]],
    ];
    [$bg, $accent, $badge] = $palettes[$book['target_program']] ?? [[15, 23, 42], [168, 85, 247], [88, 28, 135]];

    $img = imagecreatetruecolor(600, 800);
    $cBg     = imagecolorallocate($img, $bg[0], $bg[1], $bg[2]);
    $cAccent = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
    $cBadge  = imagecolorallocate($img, $badge[0], $badge[1], $badge[2]);
    $cWhite  = imagecolorallocate($img, 248, 250, 252);
    $cMuted  = imagecolorallocate($img, 148, 163, 184);

    imagefilledrectangle($img, 0, 0, 600, 800, $cBg);
    imagefilledrectangle($img, 0, 0, 600, 16, $cAccent);
    imagefilledrectangle($img, 50, 70, 550, 120, $cBadge);

    $badgeText = strtoupper($book['target_program'] . ' • ' . $book['category_tag']);
    imagestring($img, 5, 65, 87, $badgeText, $cAccent);

    $y = 220;
    foreach (array_slice(explode("\n", wordwrap($book['title'], 32, "\n", true)), 0, 7) as $line) {
        imagestring($img, 5, 50, $y, $line, $cWhite);
        $y += 28;
    }

    imagestring($img, 4, 50, 540, 'By ' . substr($book['author'], 0, 42), $cMuted);
    imagestring($img, 3, 50, 740, 'SMARTLIB AI • COVER GENERATED', $cAccent);

    $saved = imagejpeg($img, $destPath, 88);
    imagedestroy($img);
    return $saved;
}

$kept = 0;
$downloaded = 0;
$generated = 0;
$missing = 0;

foreach ($books as $book) {
    $fileName = basename($book['cover_image']) ?: ('book_' . (int)$book['id'] . '.jpg');
    $destPath = $uploadDir . '/' . $fileName;

    if (hasValidImage($destPath)) {
        $kept++;
        continue;
    }

    if (downloadCoverFromOpenLibrary($book['title'], $destPath)) {
        $downloaded++;
        continue;
    }

    if (generateGdFallbackCover($book, $destPath)) {
        $generated++;
    } else {
        $missing++;
    }
}

echo "Done! Kept: {$kept}, Downloaded: {$downloaded}, Generated (GD): {$generated}, Missing: {$missing}\n";