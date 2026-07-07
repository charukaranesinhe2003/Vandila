<?php
// One-time helper to copy wechat QR from UI image folder
$src = __DIR__ . '/../../../UI image/wechat.jpeg';
$dst = __DIR__ . '/wechat-qr.jpeg';
if (file_exists($src) && !file_exists($dst)) {
    copy($src, $dst);
    echo 'Copied!';
} elseif (file_exists($dst)) {
    echo 'Already exists.';
} else {
    echo 'Source not found: ' . $src;
}
