<?php
$context = stream_context_create([
    'http' => [
        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        'header' => 'Accept: image/png,image/*\r\n'
    ]
]);

$images = [
    'visa.png' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/200px-Visa_Inc._logo.svg.png',
    'mastercard.png' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/200px-Mastercard-logo.svg.png',
    'amex.png' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/American_Express_logo_%282018%29.svg/200px-American_Express_logo_%282018%29.svg.png',
    'discover.png' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/57/Discover_Card_logo.svg/200px-Discover_Card_logo.svg.png'
];

foreach ($images as $name => $url) {
    $content = file_get_contents($url, false, $context);
    if ($content !== false) {
        file_put_contents(__DIR__ . '/assets/images/' . $name, $content);
        echo "Downloaded $name\n";
    } else {
        echo "Failed to download $name\n";
    }
}
?>
