<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$mediaByTitle = [
    'Incredible Journey!' => 'assets/images/stories/story-sigiriya.webp',
    'Amazing Wildlife' => 'assets/images/stories/story-yala-wildlife.webp',
    'Beautiful Scenery' => 'assets/images/stories/story-ella-tea.webp',
    'Fascinating History' => 'assets/images/stories/story-anuradhapura.webp',
];

$root = realpath(__DIR__ . '/..');
$backupDir = $root . '/storage/backups';
if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

$lookup = $pdo->prepare('SELECT id, title, destination, photo_path FROM client_experiences WHERE title = ? LIMIT 1');
$photoCount = $pdo->prepare('SELECT COUNT(*) FROM client_experience_photos WHERE experience_id = ?');
$insert = $pdo->prepare('INSERT INTO client_experience_photos (experience_id, photo_path, alt_text, sort_order, is_cover) VALUES (?, ?, ?, 1, 1)');
$update = $pdo->prepare('UPDATE client_experiences SET photo_path = ? WHERE id = ?');
$planned = [];

foreach ($mediaByTitle as $title => $path) {
    $lookup->execute([$title]);
    $experience = $lookup->fetch(PDO::FETCH_ASSOC);
    if (!$experience || !is_file($root . '/' . $path)) continue;
    $photoCount->execute([(int)$experience['id']]);
    if ((int)$photoCount->fetchColumn() > 0) continue;
    $planned[] = ['experience' => $experience, 'path' => $path];
}

$backupPath = $backupDir . '/experience-media-rollback-' . date('Ymd-His') . '.sql';
$rollback = ['-- Vandila experience media rollback', 'START TRANSACTION;'];
foreach ($planned as $item) {
    $experience = $item['experience'];
    $rollback[] = 'DELETE FROM `client_experience_photos` WHERE `experience_id`=' . (int)$experience['id'] . ' AND `photo_path`=' . $pdo->quote($item['path']) . ';';
    $oldPath = $experience['photo_path'] === null ? 'NULL' : $pdo->quote((string)$experience['photo_path']);
    $rollback[] = 'UPDATE `client_experiences` SET `photo_path`=' . $oldPath . ' WHERE `id`=' . (int)$experience['id'] . ';';
}
$rollback[] = 'COMMIT;';
file_put_contents($backupPath, implode(PHP_EOL, $rollback) . PHP_EOL);

$pdo->beginTransaction();
try {
    foreach ($planned as $item) {
        $experience = $item['experience'];
        $alt = $experience['title'] . ' in ' . ($experience['destination'] ?: 'Sri Lanka');
        $insert->execute([(int)$experience['id'], $item['path'], $alt]);
        if (empty($experience['photo_path'])) {
            $update->execute([$item['path'], (int)$experience['id']]);
        }
    }
    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $error;
}

echo json_encode([
    'experiences_evaluated' => count($mediaByTitle),
    'photo_records_added' => count($planned),
    'rollback_file' => $backupPath,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;

