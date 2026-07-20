<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$sourceDir = $argv[1] ?? (__DIR__ . '/../assets/images/New folder');
$dryRun = in_array('--dry-run', $argv, true);
$projectRoot = realpath(__DIR__ . '/..');
$sourceDir = realpath($sourceDir) ?: '';

if (!$projectRoot || !$sourceDir || !is_dir($sourceDir)) {
    fwrite(STDERR, "Image source directory was not found.\n");
    exit(1);
}

$logsDir = $projectRoot . '/storage/logs';
$backupsDir = $projectRoot . '/storage/backups';
if (!is_dir($logsDir)) mkdir($logsDir, 0755, true);
if (!is_dir($backupsDir)) mkdir($backupsDir, 0755, true);

function mediaSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    return trim((string)$value, '-') ?: 'image';
}

function normalizedMediaName(string $value): string
{
    $value = pathinfo($value, PATHINFO_FILENAME);
    $value = preg_replace('/^\d+(?=[a-z])/i', '', $value);
    $value = preg_replace('/\d+$/', '', (string)$value);
    $value = strtolower((string)$value);
    $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim(preg_replace('/\s+/', ' ', (string)$value));
}

function imageOrder(string $filename): int
{
    $base = pathinfo($filename, PATHINFO_FILENAME);
    if (preg_match('/(\d+)$/', $base, $match)) return (int)$match[1];
    if (preg_match('/^(\d+)(?=[a-z])/i', $base, $match)) return (int)$match[1];
    return 0;
}

function decodeList($value): array
{
    if (is_array($value)) return array_values(array_filter($value, 'is_string'));
    $decoded = json_decode((string)$value, true);
    return is_array($decoded) ? array_values(array_filter($decoded, 'is_string')) : [];
}

function appendUnique(array $existing, array $incoming): array
{
    $seen = [];
    $result = [];
    foreach (array_merge($existing, $incoming) as $item) {
        $item = trim((string)$item);
        if ($item === '' || isset($seen[strtolower($item)])) continue;
        $seen[strtolower($item)] = true;
        $result[] = $item;
    }
    return $result;
}

function exactRow(PDO $pdo, string $table, string $column, array $names): ?array
{
    foreach ($names as $name) {
        $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE LOWER(`$column`) = LOWER(?) LIMIT 1");
        $stmt->execute([$name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) return $row;
    }
    return null;
}

function sqlValue(PDO $pdo, $value): string
{
    if ($value === null) return 'NULL';
    return $pdo->quote((string)$value);
}

function restoreUpdate(PDO $pdo, string $table, array $row, array $columns): string
{
    $sets = [];
    foreach ($columns as $column) $sets[] = '`' . $column . '`=' . sqlValue($pdo, $row[$column] ?? null);
    return 'UPDATE `' . $table . '` SET ' . implode(', ', $sets) . ' WHERE `id`=' . (int)$row['id'] . ';';
}

function mediaConfiguration(): array
{
    return [
        "adam s peak" => [
            'label' => "Adam's Peak", 'category' => 'Culture & Adventure', 'destination' => 'Nuwara Eliya',
            'place' => ["Adam's Peak"], 'create_place' => true, 'place_type' => 'viewpoint',
            'story' => 'the-sacred-climb-of-adam-s-peak', 'tour_terms' => [],
        ],
        'anuradhapura sacred city' => [
            'label' => 'Anuradhapura Sacred City', 'category' => 'Culture', 'destination' => 'Anuradhapura',
            'place' => ['Anuradhapura Sacred City'], 'create_place' => true, 'place_type' => 'cultural',
            'tour_terms' => ['anuradhapura royal palaces'],
        ],
        'arugam bay' => [
            'label' => 'Arugam Bay', 'category' => 'Beaches', 'destination' => 'Yala & The Deep South',
            'place' => ['Arugam Bay'], 'create_place' => true, 'place_type' => 'beach', 'tour_terms' => [],
        ],
        'bandaranaike international airport' => [
            'label' => 'Bandaranaike International Airport', 'category' => 'Travel', 'destination' => null,
            'place' => ['Bandaranaike International Airport (BIA)'], 'create_place' => false, 'place_type' => 'other',
            'tour_terms' => [],
        ],
        'bentota beach' => [
            'label' => 'Bentota Beach', 'category' => 'Beaches', 'destination' => 'Kalutara',
            'place' => ['Bentota Beach'], 'create_place' => true, 'place_type' => 'beach', 'tour_terms' => [],
        ],
        'cankili thoppu jaffna royal ruins' => [
            'label' => 'Cankili Thoppu & Jaffna Royal Ruins', 'category' => 'Culture', 'destination' => 'Jaffna & The North',
            'place' => ['Cankili Thoppu & Jaffna Royal Ruins'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['cankili thoppu jaffna royal ruins'],
        ],
        'colombo lotus tower' => [
            'label' => 'Colombo Lotus Tower', 'category' => 'City', 'destination' => 'Colombo',
            'place' => ['Colombo Lotus Tower'], 'create_place' => true, 'place_type' => 'viewpoint', 'tour_terms' => [],
        ],
        'dambadeniya royal palace ruins' => [
            'label' => 'Dambadeniya Royal Palace Ruins', 'category' => 'Culture', 'destination' => 'North Western Kingdoms',
            'place' => ['Dambadeniya Royal Palace Ruins'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['dambadeniya royal palace ruins'],
        ],
        'dambulla royal cave temple' => [
            'label' => 'Dambulla Royal Cave Temple', 'category' => 'Culture', 'destination' => 'Dambulla',
            'place' => ['Dambulla Royal Cave Temple'], 'create_place' => false, 'place_type' => 'temple',
            'tour_terms' => ['dambulla royal cave temple'],
        ],
        'dimbulagala forest hermitage' => [
            'label' => 'Dimbulagala Forest Hermitage', 'category' => 'Culture', 'destination' => 'Polonnaruwa',
            'place' => ['Dimbulagala Forest Hermitage'], 'create_place' => false, 'place_type' => 'temple',
            'tour_terms' => ['dimbulagala forest hermitage'],
        ],
        'galle dutch fort' => [
            'label' => 'Galle Dutch Fort', 'category' => 'Culture', 'destination' => 'Galle',
            'place' => ['Galle Fort', 'Galle Dutch Fort'], 'create_place' => false, 'place_type' => 'cultural',
            'tour_terms' => ['galle fort'],
        ],
        'hikkaduwa coral reef' => [
            'label' => 'Hikkaduwa Coral Reef', 'category' => 'Marine Life', 'destination' => 'Galle',
            'place' => ['Hikkaduwa Coral Reef'], 'create_place' => true, 'place_type' => 'activity', 'tour_terms' => [],
        ],
        'horton plains world s end' => [
            'label' => "Horton Plains & World's End", 'category' => 'Nature', 'destination' => 'Nuwara Eliya',
            'place' => ["Horton Plains & World's End"], 'create_place' => true, 'place_type' => 'viewpoint',
            'tour_terms' => [],
        ],
        'kumara pokuna' => [
            'label' => 'Kumara Pokuna', 'category' => 'Culture', 'destination' => 'Polonnaruwa',
            'place' => ['Kumara Pokuna'], 'create_place' => false, 'place_type' => 'visit',
            'story' => 'the-golden-age-of-polonnaruwa', 'story_priority' => 20, 'tour_terms' => ['kumara pokuna'],
        ],
        'kuttam pokuna' => [
            'label' => 'Kuttam Pokuna', 'category' => 'Culture', 'destination' => 'Anuradhapura',
            'place' => ['Kuttam Pokuna'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['kuttam pokuna'],
        ],
        'magul maha viharaya' => [
            'label' => 'Magul Maha Viharaya', 'category' => 'Culture', 'destination' => 'Lahugala',
            'place' => ['Magul Maha Viharaya'], 'create_place' => false, 'place_type' => 'visit',
            'story' => 'the-princess-and-the-tsunami', 'story_priority' => 10,
            'tour_terms' => ['magul maha viharaya'],
        ],
        'mattala rajapaksa international airport' => [
            'label' => 'Mattala Rajapaksa International Airport', 'category' => 'Travel', 'destination' => 'The Kingdom of Rohana',
            'place' => ['Mattala Rajapaksa International Airport'], 'create_place' => true, 'place_type' => 'other',
            'tour_terms' => [],
        ],
        'minneriya national park' => [
            'label' => 'Minneriya National Park', 'category' => 'Wildlife', 'destination' => 'Cultural Triangle',
            'place' => ['Minneriya National Park'], 'create_place' => true, 'place_type' => 'wildlife',
            'story' => 'the-great-elephant-gathering', 'story_priority' => 10,
            'tour_terms' => ['minneriya national park'],
        ],
        'mirissa beach' => [
            'label' => 'Mirissa Beach', 'category' => 'Beaches', 'destination' => 'Yala & The Deep South',
            'place' => ['Mirissa Beach'], 'create_place' => false, 'place_type' => 'beach',
            'tour_terms' => ['mirissa beach'],
        ],
        'nilavelibeashhotel' => [
            'label' => 'Nilaveli Beach Hotel', 'category' => 'Hotels', 'destination' => 'Trincomalee',
            'hotel' => ['Nilaveli Beach Hotel'], 'tour_terms' => ['nilaveli beach hotel'],
        ],
        'nine arch bridge' => [
            'label' => 'Nine Arch Bridge', 'category' => 'Nature', 'destination' => 'Ella & The High Country',
            'place' => ['Nine Arch Bridge'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['nine arch bridge'],
        ],
        'nuwara eliya' => [
            'label' => 'Nuwara Eliya', 'category' => 'Nature', 'destination' => 'Nuwara Eliya',
            'tour_terms' => ['nuwara eliya', 'grand hotel'],
        ],
        'panduwasnuwara royal palace' => [
            'label' => 'Panduwasnuwara Royal Palace', 'category' => 'Culture', 'destination' => 'North Western Kingdoms',
            'place' => ['Panduwasnuwara Royal Palace'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['panduwasnuwara royal palace'],
        ],
        'pinnawala elephant orphanage' => [
            'label' => 'Pinnawala Elephant Orphanage', 'category' => 'Wildlife', 'destination' => null,
            'place' => ['Pinnawala Elephant Orphanage'], 'create_place' => true, 'place_type' => 'wildlife',
            'tour_terms' => ['pinnawala elephant orphanage'],
        ],
        'polonnaruwa ancient city' => [
            'label' => 'Polonnaruwa Ancient City', 'category' => 'Culture', 'destination' => 'Polonnaruwa',
            'place' => ['Polonnaruwa Ancient City Cycling Tour', 'Polonnaruwa Ancient City'],
            'create_place' => false, 'place_type' => 'activity', 'story' => 'the-golden-age-of-polonnaruwa',
            'story_priority' => 10, 'tour_terms' => ['royal palace of polonnaruwa', 'polonnaruwa ancient city'],
        ],
        'ranmasu uyana' => [
            'label' => 'Ranmasu Uyana', 'category' => 'Culture', 'destination' => 'Anuradhapura',
            'place' => ['Ranmasu Uyana'], 'create_place' => false, 'place_type' => 'visit',
            'story' => 'saliya-and-asokamala', 'story_priority' => 10, 'tour_terms' => ['ranmasu uyana'],
        ],
        'richmond castle' => [
            'label' => 'Richmond Castle', 'category' => 'Culture', 'destination' => 'Kalutara',
            'place' => ['Richmond Castle'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['richmond castle'],
        ],
        'sitawaka royal palace ruins' => [
            'label' => 'Sitawaka Royal Palace Ruins', 'category' => 'Culture', 'destination' => 'Avissawella',
            'place' => ['Sitawaka Royal Palace Ruins'], 'create_place' => false, 'place_type' => 'visit',
            'story' => 'the-sitawaka-kingdom', 'story_priority' => 10,
            'tour_terms' => ['sitawaka royal palace ruins'],
        ],
        'temple of the sacred tooth relic' => [
            'label' => 'Temple of the Sacred Tooth Relic', 'category' => 'Culture', 'destination' => 'Kandy',
            'place' => ['Temple of the Tooth & Royal Palace Complex', 'Temple of the Sacred Tooth Relic'],
            'create_place' => false, 'place_type' => 'temple', 'story' => 'the-fall-of-the-kandyan-kingdom',
            'story_priority' => 10,
            'tour_terms' => ['temple of the tooth royal palace complex', 'temple of the sacred tooth relic'],
        ],
        'the blue water' => [
            'label' => 'The Blue Water Hotel & Spa', 'category' => 'Hotels', 'destination' => 'Wadduwa',
            'hotel' => ['The Blue Water Hotel & Spa'], 'story' => 'the-architecture-of-geoffrey-bawa',
            'story_priority' => 10, 'tour_terms' => ['the blue water hotel spa'],
        ],
        'trincomalee koneswaram temple' => [
            'label' => 'Trincomalee Koneswaram Temple', 'category' => 'Culture', 'destination' => 'Trincomalee',
            'place' => ['Trincomalee Koneswaram Temple'], 'create_place' => true, 'place_type' => 'temple',
            'tour_terms' => [],
        ],
        'udawalawe national park' => [
            'label' => 'Udawalawe National Park', 'category' => 'Wildlife', 'destination' => 'The Kingdom of Rohana',
            'place' => ['Udawalawe National Park'], 'create_place' => true, 'place_type' => 'wildlife',
            'tour_terms' => [],
        ],
        'yala national park' => [
            'label' => 'Yala National Park', 'category' => 'Wildlife', 'destination' => 'Yala & The Deep South',
            'place' => ['Yala National Park'], 'create_place' => false, 'place_type' => 'wildlife',
            'tour_terms' => ['yala national park'],
        ],
        'yapahuwa rock fortress' => [
            'label' => 'Yapahuwa Rock Fortress', 'category' => 'Culture', 'destination' => 'North Western Kingdoms',
            'place' => ['Yapahuwa Rock Fortress'], 'create_place' => false, 'place_type' => 'visit',
            'tour_terms' => ['yapahuwa rock fortress'],
        ],
    ];
}

function storySlugForFile(array $config, array $file): ?string
{
    if ($file['group'] === 'magul maha viharaya' && $file['order'] >= 3) return 'the-queens-of-sri-lanka';
    return $config['story'] ?? null;
}

function routeMatchesConfig(string $routeName, array $config): bool
{
    $route = normalizedMediaName($routeName);
    foreach ($config['tour_terms'] ?? [] as $term) {
        $term = normalizedMediaName($term);
        if ($term !== '' && ($route === $term || strpos($route, $term) !== false || strpos($term, $route) !== false)) return true;
    }
    return false;
}

$configs = mediaConfiguration();
$mimeMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$files = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sourceDir, FilesystemIterator::SKIP_DOTS));

foreach ($iterator as $entry) {
    if (!$entry->isFile() || substr($entry->getFilename(), 0, 1) === '.') continue;
    $name = $entry->getFilename();
    $extension = strtolower($entry->getExtension());
    $group = normalizedMediaName($name);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($entry->getPathname()) ?: '';
    $dimensions = @getimagesize($entry->getPathname());
    $hash = hash_file('sha256', $entry->getPathname());
    $config = $configs[$group] ?? null;
    $valid = isset($mimeMap[$mime]) && in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)
        && $dimensions !== false && $entry->getSize() > 0 && $entry->getSize() <= 5242880;
    $reason = '';
    if (!$valid) {
        $reason = !in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)
            ? 'Unsupported extension; the admin uploader accepts JPG, PNG, and WEBP only.'
            : 'The file failed the admin uploader MIME, image, or 5 MB size validation.';
    } elseif (!$config) {
        $reason = 'No exact normalized filename-group mapping was found.';
    }

    $targetExtension = $mimeMap[$mime] ?? $extension;
    $targetRelative = $config
        ? 'assets/uploads/imported-media/' . mediaSlug($config['label']) . '/' . mediaSlug(pathinfo($name, PATHINFO_FILENAME)) . '-' . substr($hash, 0, 12) . '.' . $targetExtension
        : null;
    $files[] = [
        'filename' => $name,
        'source' => $entry->getPathname(),
        'normalized' => $group,
        'group' => $group,
        'order' => imageOrder($name),
        'size' => $entry->getSize(),
        'mime' => $mime,
        'width' => $dimensions[0] ?? null,
        'height' => $dimensions[1] ?? null,
        'aspect_ratio' => $dimensions ? round($dimensions[0] / max(1, $dimensions[1]), 2) : null,
        'hash' => $hash,
        'valid' => $valid,
        'config' => $config,
        'target' => $targetRelative,
        'status' => !$valid ? 'Invalid file' : (!$config ? 'Unmatched' : 'Planned'),
        'reason' => $reason,
        'targets' => [],
    ];
}

usort($files, static function ($a, $b) {
    return [$a['group'], $a['order'], $a['filename']] <=> [$b['group'], $b['order'], $b['filename']];
});

$destinations = [];
foreach ($pdo->query('SELECT * FROM destinations')->fetchAll(PDO::FETCH_ASSOC) as $row) $destinations[strtolower($row['name'])] = $row;
$stories = [];
foreach ($pdo->query('SELECT * FROM gallery_stories')->fetchAll(PDO::FETCH_ASSOC) as $row) $stories[$row['slug']] = $row;
$tours = [];
foreach ($pdo->query('SELECT id, title, cover_image, gallery_images FROM tours')->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $row['routes'] = [];
    $tours[(int)$row['id']] = $row;
}
$routeRows = $pdo->query('SELECT id, tour_id, place_id, place_name, sort_order FROM tour_places ORDER BY tour_id, sort_order')->fetchAll(PDO::FETCH_ASSOC);
foreach ($routeRows as $route) if (isset($tours[(int)$route['tour_id']])) $tours[(int)$route['tour_id']]['routes'][] = $route;

$placesByGroup = [];
$hotelsByGroup = [];
$destinationByGroup = [];
$storyBySlug = [];
$tourGroups = [];

foreach ($configs as $group => $config) {
    if (!empty($config['destination'])) {
        $destinationByGroup[$group] = $destinations[strtolower($config['destination'])] ?? null;
    }
    if (!empty($config['place'])) {
        $placesByGroup[$group] = exactRow($pdo, 'places', 'name', $config['place']);
    }
    if (!empty($config['hotel'])) {
        $hotelsByGroup[$group] = exactRow($pdo, 'hotels', 'name', $config['hotel']);
    }
    foreach ($tours as $tourId => $tour) {
        foreach ($tour['routes'] as $route) {
            if (routeMatchesConfig($route['place_name'], $config)) {
                $tourGroups[$tourId][$group] = (int)$route['sort_order'];
                break;
            }
        }
    }
}

foreach ($files as &$file) {
    if (!$file['valid'] || !$file['config']) continue;
    $config = $file['config'];
    $group = $file['group'];
    $storySlug = storySlugForFile($config, $file);
    if (!empty($destinationByGroup[$group])) {
        $file['targets'][] = ['type' => 'destination', 'id' => (int)$destinationByGroup[$group]['id'], 'name' => $destinationByGroup[$group]['name']];
    }
    if (array_key_exists($group, $placesByGroup)) {
        $place = $placesByGroup[$group];
        $file['targets'][] = ['type' => 'place', 'id' => $place ? (int)$place['id'] : null, 'name' => $config['place'][0], 'create' => !$place && !empty($config['create_place'])];
    }
    if (!empty($hotelsByGroup[$group])) {
        $file['targets'][] = ['type' => 'hotel', 'id' => (int)$hotelsByGroup[$group]['id'], 'name' => $hotelsByGroup[$group]['name']];
    }
    if ($storySlug && isset($stories[$storySlug])) {
        $storyBySlug[$storySlug] = $stories[$storySlug];
        $file['targets'][] = ['type' => 'story', 'id' => (int)$stories[$storySlug]['id'], 'name' => $stories[$storySlug]['topic']];
    }
    foreach ($tourGroups as $tourId => $groups) {
        if (isset($groups[$group])) $file['targets'][] = ['type' => 'tour', 'id' => $tourId, 'name' => $tours[$tourId]['title']];
    }
    $file['targets'][] = ['type' => 'gallery', 'id' => null, 'name' => 'Main Gallery'];
    if (!$file['targets']) {
        $file['status'] = 'Unmatched';
        $file['reason'] = 'The filename group did not resolve to a database entity.';
    } else {
        $file['reason'] = 'Exact normalized filename-group match confirmed against database entities and route names.';
    }
}
unset($file);

function reportPayload(array $files, bool $dryRun, array $extra = []): array
{
    $counts = [
        'scanned' => count($files), 'imported' => 0, 'already_existing' => 0, 'invalid' => 0,
        'unmatched' => 0, 'ambiguous' => 0, 'failed' => 0, 'gallery_images' => 0,
        'tour_images' => 0, 'destination_images' => 0, 'place_images' => 0, 'story_images' => 0, 'hotel_images' => 0,
    ];
    foreach ($files as $file) {
        $statusKey = strtolower(str_replace(' ', '_', $file['status']));
        if ($statusKey === 'invalid_file') $counts['invalid']++;
        elseif (isset($counts[$statusKey])) $counts[$statusKey]++;
        foreach (array_unique(array_column($file['targets'], 'type')) as $type) {
            $key = $type . '_images';
            if (isset($counts[$key])) $counts[$key]++;
        }
    }
    return array_merge(['mode' => $dryRun ? 'dry-run' : 'import', 'generated_at' => date(DATE_ATOM), 'summary' => $counts, 'files' => $files], $extra);
}

function writeReports(string $logsDir, array $payload, bool $dryRun): void
{
    $suffix = $dryRun ? '-dry-run' : '';
    file_put_contents($logsDir . '/image-import-report' . $suffix . '.json', json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $lines = [
        'Vandila media import report',
        'Mode: ' . $payload['mode'],
        'Generated: ' . $payload['generated_at'],
        '',
    ];
    foreach ($payload['summary'] as $key => $value) $lines[] = ucwords(str_replace('_', ' ', $key)) . ': ' . $value;
    $lines[] = '';
    $lines[] = 'Filename | Entity targets | Role | Final path | Status | Confidence | Reason';
    $lines[] = str_repeat('-', 180);
    foreach ($payload['files'] as $file) {
        $targets = implode(', ', array_map(static fn($target) => $target['type'] . ': ' . $target['name'], $file['targets']));
        $role = $file['order'] === 0 ? 'primary candidate + gallery' : 'gallery';
        $confidence = in_array($file['status'], ['Invalid file', 'Unmatched'], true) ? 'Unmatched' : 'High';
        $lines[] = implode(' | ', [$file['filename'], $targets ?: '-', $role, $file['target'] ?: '-', $file['status'], $confidence, $file['reason']]);
    }
    file_put_contents($logsDir . '/image-import-report' . $suffix . '.txt', implode(PHP_EOL, $lines) . PHP_EOL);
}

if ($dryRun) {
    $payload = reportPayload($files, true);
    writeReports($logsDir, $payload, true);
    echo json_encode($payload['summary'], JSON_PRETTY_PRINT) . PHP_EOL;
    exit(0);
}

$timestamp = date('Ymd-His');
$rollbackPath = $backupsDir . '/image-import-rollback-' . $timestamp . '.sql';
$rollback = [
    '-- Vandila image import rollback generated ' . date(DATE_ATOM),
    'START TRANSACTION;',
];

$affectedTourIds = array_keys($tourGroups);
foreach ($affectedTourIds as $id) {
    $row = $tours[$id];
    $rollback[] = restoreUpdate($pdo, 'tours', $row, ['cover_image', 'gallery_images']);
}
foreach ($stories as $row) {
    $rollback[] = restoreUpdate($pdo, 'gallery_stories', $row, ['cover_image', 'banner_image', 'quote_image', 'cta_image']);
}
foreach ($destinationByGroup as $row) {
    if ($row) $rollback[] = restoreUpdate($pdo, 'destinations', $row, ['image_url', 'hero_image', 'banner_image']);
}
foreach ($placesByGroup as $row) {
    if ($row) $rollback[] = restoreUpdate($pdo, 'places', $row, ['destination_id', 'main_image', 'gallery_images']);
}
foreach ($hotelsByGroup as $row) {
    if ($row) $rollback[] = restoreUpdate($pdo, 'hotels', $row, ['main_image', 'gallery_images', 'gallery_alt_json']);
}
foreach ($routeRows as $row) {
    $rollback[] = 'UPDATE `tour_places` SET `place_id`=' . sqlValue($pdo, $row['place_id']) . ' WHERE `id`=' . (int)$row['id'] . ';';
}

$existingGalleryRows = $pdo->query("SELECT * FROM gallery_images WHERE image_path LIKE 'assets/uploads/imported-media/%'")->fetchAll(PDO::FETCH_ASSOC);
$existingDestinationPhotoRows = $pdo->query("SELECT * FROM destination_photos WHERE image_path LIKE 'assets/uploads/imported-media/%'")->fetchAll(PDO::FETCH_ASSOC);
$rollback[] = "DELETE FROM `gallery_images` WHERE `image_path` LIKE 'assets/uploads/imported-media/%';";
foreach ($existingGalleryRows as $row) {
    $rollback[] = 'INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES (' . implode(',', [
        (int)$row['id'], sqlValue($pdo, $row['story_id']), sqlValue($pdo, $row['name']), sqlValue($pdo, $row['category']),
        sqlValue($pdo, $row['location']), sqlValue($pdo, $row['description']), sqlValue($pdo, $row['image_path']),
        sqlValue($pdo, $row['aspect_ratio']), (int)$row['sort_order'], sqlValue($pdo, $row['created_at']),
    ]) . ');';
}
$rollback[] = "DELETE FROM `destination_photos` WHERE `image_path` LIKE 'assets/uploads/imported-media/%';";
foreach ($existingDestinationPhotoRows as $row) {
    $rollback[] = 'INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES (' . implode(',', [
        (int)$row['id'], (int)$row['destination_id'], sqlValue($pdo, $row['name']), sqlValue($pdo, $row['location']),
        sqlValue($pdo, $row['description']), sqlValue($pdo, $row['image_path']), sqlValue($pdo, $row['aspect_ratio']),
        (int)$row['sort_order'], sqlValue($pdo, $row['created_at']),
    ]) . ');';
}
$rollback[] = "DELETE FROM `places` WHERE `seed_key` LIKE 'image-import:place:%';";
$rollback[] = 'COMMIT;';
file_put_contents($rollbackPath, implode(PHP_EOL, array_unique($rollback)) . PHP_EOL);

$copied = 0;
$alreadyCopied = 0;
foreach ($files as &$file) {
    if (!$file['valid'] || !$file['config'] || !$file['target']) continue;
    $targetFull = $projectRoot . '/' . $file['target'];
    $targetDir = dirname($targetFull);
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    if (is_file($targetFull)) {
        if (hash_file('sha256', $targetFull) === $file['hash']) {
            $file['status'] = 'Already existing';
            $alreadyCopied++;
            continue;
        }
        $file['status'] = 'Failed';
        $file['reason'] = 'The deterministic target path exists with different file content.';
        continue;
    }
    if (!copy($file['source'], $targetFull)) {
        $file['status'] = 'Failed';
        $file['reason'] = 'File copy failed.';
        continue;
    }
    $file['status'] = 'Imported';
    $copied++;
}
unset($file);

$usable = array_values(array_filter($files, static fn($file) => in_array($file['status'], ['Imported', 'Already existing'], true)));
$pathsByGroup = [];
foreach ($usable as $file) $pathsByGroup[$file['group']][] = $file;

$pdo->beginTransaction();
try {
    foreach ($configs as $group => $config) {
        if (empty($pathsByGroup[$group])) continue;
        usort($pathsByGroup[$group], static fn($a, $b) => [$a['order'], $a['filename']] <=> [$b['order'], $b['filename']]);
        $paths = array_column($pathsByGroup[$group], 'target');
        $primary = $paths[0];
        $destination = $destinationByGroup[$group] ?? null;

        if (array_key_exists($group, $placesByGroup)) {
            $place = $placesByGroup[$group];
            if (!$place && !empty($config['create_place'])) {
                $stmt = $pdo->prepare("INSERT INTO places
                    (name,type,destination_id,short_description,full_description,main_image,gallery_images,activities,is_active,seed_key)
                    VALUES (?,?,?,?,?,?,?,'[]',1,?)");
                $description = 'Visitor photographs of ' . $config['label'] . '.';
                $stmt->execute([
                    $config['place'][0], $config['place_type'] ?? 'visit', $destination['id'] ?? null,
                    $description, $description, $primary, json_encode(array_slice($paths, 1), JSON_UNESCAPED_SLASHES),
                    'image-import:place:' . mediaSlug($config['place'][0]),
                ]);
                $place = exactRow($pdo, 'places', 'name', [$config['place'][0]]);
                $placesByGroup[$group] = $place;
            } elseif ($place) {
                $gallery = appendUnique(decodeList($place['gallery_images'] ?? '[]'), $paths);
                $main = trim((string)($place['main_image'] ?? '')) ?: $primary;
                $stmt = $pdo->prepare('UPDATE places SET destination_id=COALESCE(destination_id, ?), main_image=?, gallery_images=? WHERE id=?');
                $stmt->execute([$destination['id'] ?? null, $main, json_encode($gallery, JSON_UNESCAPED_SLASHES), $place['id']]);
            }
        }

        if ($destination) {
            $main = trim((string)($destination['image_url'] ?? '')) ?: $primary;
            $hero = trim((string)($destination['hero_image'] ?? '')) ?: $main;
            $banner = trim((string)($destination['banner_image'] ?? '')) ?: $hero;
            $pdo->prepare('UPDATE destinations SET image_url=?, hero_image=?, banner_image=? WHERE id=?')
                ->execute([$main, $hero, $banner, $destination['id']]);

            $exists = $pdo->prepare('SELECT id FROM destination_photos WHERE destination_id=? AND image_path=? LIMIT 1');
            $insert = $pdo->prepare('INSERT INTO destination_photos (destination_id,name,location,description,image_path,aspect_ratio,sort_order) VALUES (?,?,?,?,?,?,?)');
            foreach ($pathsByGroup[$group] as $index => $file) {
                $exists->execute([$destination['id'], $file['target']]);
                if (!$exists->fetchColumn()) {
                    $insert->execute([$destination['id'], $config['label'], $config['label'], 'Photograph of ' . $config['label'] . '.', $file['target'], $file['aspect_ratio'], $file['order'] ?: $index]);
                }
            }
        }

        if (!empty($hotelsByGroup[$group])) {
            $hotel = $hotelsByGroup[$group];
            $main = trim((string)($hotel['main_image'] ?? '')) ?: $primary;
            $gallery = appendUnique(decodeList($hotel['gallery_images'] ?? '[]'), array_slice($paths, 1));
            $alts = json_decode((string)($hotel['gallery_alt_json'] ?? '{}'), true);
            if (!is_array($alts)) $alts = [];
            foreach ($gallery as $path) if (!isset($alts[$path])) $alts[$path] = $config['label'];
            $pdo->prepare('UPDATE hotels SET main_image=?, gallery_images=?, gallery_alt_json=? WHERE id=?')
                ->execute([$main, json_encode($gallery, JSON_UNESCAPED_SLASHES), json_encode($alts, JSON_UNESCAPED_SLASHES), $hotel['id']]);
        }
    }

    foreach ($stories as $slug => $story) {
        $storyFiles = [];
        foreach ($usable as $file) {
            if (storySlugForFile($file['config'], $file) !== $slug) continue;
            $priority = (int)($file['config']['story_priority'] ?? 10);
            $storyFiles[] = ['priority' => $priority, 'order' => $file['order'], 'filename' => $file['filename'], 'path' => $file['target']];
        }
        if (!$storyFiles) continue;
        usort($storyFiles, static fn($a, $b) => [$a['priority'], $a['order'], $a['filename']] <=> [$b['priority'], $b['order'], $b['filename']]);
        $storyPaths = array_column($storyFiles, 'path');
        $cover = $storyPaths[0];
        $banner = $storyPaths[1] ?? $cover;
        $quote = $storyPaths[2] ?? $cover;
        $cta = $storyPaths[3] ?? $banner;
        $pdo->prepare('UPDATE gallery_stories SET cover_image=?, banner_image=?, quote_image=?, cta_image=? WHERE id=?')
            ->execute([$cover, $banner, $quote, $cta, $story['id']]);
    }

    foreach ($tours as $tourId => $tour) {
        if (empty($tourGroups[$tourId])) continue;
        asort($tourGroups[$tourId], SORT_NUMERIC);
        $incoming = [];
        foreach (array_keys($tourGroups[$tourId]) as $group) {
            foreach ($pathsByGroup[$group] ?? [] as $file) $incoming[] = $file['target'];
        }
        if (!$incoming) continue;
        $gallery = appendUnique(decodeList($tour['gallery_images'] ?? '[]'), $incoming);
        $cover = trim((string)($tour['cover_image'] ?? '')) ?: $incoming[0];
        $pdo->prepare('UPDATE tours SET cover_image=?, gallery_images=? WHERE id=?')
            ->execute([$cover, json_encode($gallery, JSON_UNESCAPED_SLASHES), $tourId]);
    }

    foreach ($placesByGroup as $group => $place) {
        if (!$place) continue;
        foreach ($routeRows as $route) {
            if (!routeMatchesConfig($route['place_name'], $configs[$group])) continue;
            if (empty($route['place_id'])) $pdo->prepare('UPDATE tour_places SET place_id=? WHERE id=?')->execute([$place['id'], $route['id']]);
        }
    }

    $galleryExists = $pdo->prepare('SELECT id FROM gallery_images WHERE image_path=? LIMIT 1');
    $galleryInsert = $pdo->prepare('INSERT INTO gallery_images (story_id,name,category,location,description,image_path,aspect_ratio,sort_order) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($usable as $index => $file) {
        $config = $file['config'];
        $storySlug = storySlugForFile($config, $file);
        $storyId = $storySlug && isset($stories[$storySlug]) ? (int)$stories[$storySlug]['id'] : null;
        $galleryExists->execute([$file['target']]);
        if ($galleryExists->fetchColumn()) continue;
        $suffix = $file['order'] > 0 ? ' ' . $file['order'] : '';
        $galleryInsert->execute([
            $storyId, $config['label'] . $suffix, $config['category'], $config['label'],
            'Photograph of ' . $config['label'] . '.', $file['target'], $file['aspect_ratio'], $index,
        ]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, 'Database import failed and was rolled back: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$payload = reportPayload($files, false, ['rollback_file' => str_replace('\\', '/', substr($rollbackPath, strlen($projectRoot) + 1))]);
writeReports($logsDir, $payload, false);
echo json_encode($payload['summary'], JSON_PRETTY_PRINT) . PHP_EOL;
echo 'Rollback: ' . $payload['rollback_file'] . PHP_EOL;
