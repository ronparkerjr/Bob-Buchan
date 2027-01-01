<?php
// Private audiobook delivery for Teaching Believers.
// Buyers arrive here from Stripe after payment, with a per-book key.
// The MP3 files live OUTSIDE public_html (../private-audio/) so they are
// never web-accessible directly and never in the public GitHub repo.

$books = [
    'saturated' => [
        'file' => 'Saturated-audiobook.mp3',
        'parts' => ['Saturated-audiobook.mp3.partaa', 'Saturated-audiobook.mp3.partab'],
        'hash' => 'd55cc26f88f9f9ff46919c50d45371f7e82d024f655baadfcd670a519f6c1664',
    ],
    'revitalization' => [
        'file' => 'Revitalization-audiobook.mp3',
        'hash' => '91f7a949137ac28fcdcbcc20d93e3fe68242e08f2eb1be9f7252ce511fe93d09',
    ],
    'maximum-impact' => [
        'file' => 'Maximum-Impact-audiobook.mp3',
        'hash' => '6f86c8cd4ff6eec867e617ba137ca8768a0c02436957ec70b25efa86d4e6f446',
    ],
];

$book = $_GET['book'] ?? '';
$key  = $_GET['key'] ?? '';

if (!isset($books[$book]) || !hash_equals($books[$book]['hash'], hash('sha256', $key))) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "This download link is not valid. Please contact Bob through the contact form at teachingbelievers.com.";
    exit;
}

$dir = dirname(__DIR__) . '/private-audio/';
$paths = isset($books[$book]['parts'])
    ? array_map(fn($f) => $dir . $f, $books[$book]['parts'])
    : [$dir . $books[$book]['file']];
if (array_filter($paths, fn($f) => !is_file($f))) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Your audiobook is being prepared. Please contact Bob through the contact form at teachingbelievers.com and he will make sure you receive it.";
    exit;
}

set_time_limit(0);
ignore_user_abort(true);
$size = array_sum(array_map('filesize', $paths));
$name = $books[$book]['file'];

header('Content-Type: audio/mpeg');
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Content-Length: ' . $size);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

foreach ($paths as $path) {
    $fh = fopen($path, 'rb');
    while (!feof($fh)) {
        echo fread($fh, 1024 * 512);
        flush();
    }
    fclose($fh);
}
