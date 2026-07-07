<?php
$files = [
    'views/admin/dashboard.php',
    'views/admin/custom_tours.php',
    'views/admin/bookings.php',
    'views/admin/quote_templates.php',
    'views/admin/quote_builder.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        // Replace everything from <aside class="sidebar"> to </aside> with the include statement
        $newContent = preg_replace('/<aside class="sidebar">.*?<\/aside>/s', '<?php include __DIR__ . \'/../partials/admin_sidebar.php\'; ?>', $content);
        if ($newContent !== null && $newContent !== $content) {
            file_put_contents($path, $newContent);
            echo "Updated $file\n";
        } else {
            echo "No changes made or regex failed for $file\n";
        }
    } else {
        echo "File not found: $file\n";
    }
}
?>
