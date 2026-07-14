<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/dal/GalleryDAL.php';

$gallery = new GalleryDAL();
$images = $gallery->getAllImages();

echo "<pre>";
print_r($images);
echo "</pre>";
