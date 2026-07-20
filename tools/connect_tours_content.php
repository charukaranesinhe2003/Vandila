<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$dryRun = in_array('--dry-run', $argv, true);
$root = realpath(__DIR__ . '/..');
$stamp = date('Ymd-His');
$logDir = $root . '/storage/logs';
$backupDir = $root . '/storage/backups';
if (!is_dir($logDir)) mkdir($logDir, 0755, true);
if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

function slugKey(string $value): string
{
    return trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($value)), '-');
}

function matchesAny(string $haystack, array $patterns): bool
{
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $haystack)) return true;
    }
    return false;
}

function sqlValue(PDO $pdo, $value): string
{
    return $value === null ? 'NULL' : $pdo->quote((string)$value);
}

$destinations = [];
foreach ($pdo->query('SELECT * FROM destinations ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $destinations[$row['slug'] ?: slugKey($row['name'])] = $row;
}

$tours = [];
foreach ($pdo->query('SELECT * FROM tours ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $row['search_text'] = strtolower(implode(' ', [
        $row['title'] ?? '', $row['subtitle'] ?? '', $row['category'] ?? '',
        $row['location'] ?? '', $row['overview'] ?? '', $row['itinerary'] ?? '',
    ]));
    $row['destination_text'] = strtolower(implode(' ', [
        $row['title'] ?? '', $row['subtitle'] ?? '', $row['category'] ?? '', $row['location'] ?? '',
    ]));
    $row['route_places'] = [];
    $row['hotels'] = [];
    $tours[(int)$row['id']] = $row;
}

$routeStmt = $pdo->query("
    SELECT tp.*, p.name AS linked_place_name, d.name AS linked_destination_name
    FROM tour_places tp
    LEFT JOIN places p ON p.id = tp.place_id
    LEFT JOIN destinations d ON d.id = COALESCE(tp.destination_id, p.destination_id)
    ORDER BY tp.tour_id, tp.sort_order, tp.id
");
foreach ($routeStmt->fetchAll(PDO::FETCH_ASSOC) as $route) {
    $tourId = (int)$route['tour_id'];
    if (!isset($tours[$tourId])) continue;
    $text = implode(' ', [$route['place_name'] ?? '', $route['linked_place_name'] ?? '', $route['linked_destination_name'] ?? '']);
    $tours[$tourId]['route_places'][] = $text;
    $tours[$tourId]['search_text'] .= ' ' . strtolower($text);
    $tours[$tourId]['destination_text'] .= ' ' . strtolower($text);
}

$hotelRows = $pdo->query("
    SELECT DISTINCT o.tour_id, h.name
    FROM tour_hotel_options o
    INNER JOIN hotels h ON h.id = o.hotel_id
    WHERE o.is_active = 1
")->fetchAll(PDO::FETCH_ASSOC);
foreach ($hotelRows as $hotel) {
    $tourId = (int)$hotel['tour_id'];
    if (!isset($tours[$tourId])) continue;
    $tours[$tourId]['hotels'][] = $hotel['name'];
    $tours[$tourId]['search_text'] .= ' ' . strtolower($hotel['name']);
    $tours[$tourId]['destination_text'] .= ' ' . strtolower($hotel['name']);
}

// Destination rules are deliberately conservative and describe explicit tour
// places, regions, landmarks, or hotels. Airport stops are not destinations.
$destinationRules = [
    'sigiriya' => ['~\bsigiriya\b~u'],
    'polonnaruwa' => ['~\bpolonnaruwa\b~u'],
    'dambulla' => ['~\bdambulla\b~u'],
    'kandy' => ['~\bkandy\b|\bkandyan\b|temple of (?:the )?(?:sacred )?tooth~u'],
    'kurunegala' => ['~\bkurunegala\b~u'],
    'anuradhapura' => ['~\banuradhapura\b|ranmasu uyana|kuttam pokuna~u'],
    'colombo' => ['~\bcolombo\b|kotte kingdom~u'],
    'avissawella' => ['~\bavissawella\b|sitawaka~u'],
    'kalutara' => ['~\bkalutara\b|richmond castle|royal palms beach~u'],
    'jaffna' => ['~\bjaffna\b|cankili thoppu|mantri manthai~u'],
    'nuwara-eliya' => ['~nuwara eliya|grand hotel~u'],
    'lahugala' => ['~\blahugala\b|magul maha viharaya~u'],
    'passikudha' => ['~passikudha|pasikuda~u'],
    'galle' => ['~\bgalle\b|galle fort~u'],
    'wadduwa' => ['~\bwadduwa\b|blue water hotel~u'],
    'trincomalee' => ['~trincomalee|nilaveli~u'],
    'yala-the-deep-south' => ['~\byala\b|mirissa|deep south~u'],
    'ella-the-high-country' => ['~\bella\b|nine arch bridge|high country~u'],
    'cultural-triangle' => ['~cultural triangle|\bsigiriya\b|\bpolonnaruwa\b|\bdambulla\b|\banuradhapura\b|minneriya|ranmasu uyana|kuttam pokuna~u'],
    'north-western-kingdoms' => ['~north western|north-western|yapahuwa|dambadeniya|panduwasnuwara~u'],
    'jaffna-the-north' => ['~\bjaffna\b|tamil north|cankili thoppu|mantri manthai~u'],
    'the-kingdom-of-rohana' => ['~\brohana\b|lahugala|magul maha viharaya|\byala\b|deep south~u'],
];

$existingLinks = [];
foreach ($pdo->query('SELECT * FROM tour_destinations_link ORDER BY tour_id, sort_order, id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $existingLinks[(int)$row['tour_id']][(int)$row['destination_id']] = $row;
}

$plannedDestinationLinks = [];
foreach ($tours as $tourId => $tour) {
    foreach ($destinationRules as $slug => $patterns) {
        if (!isset($destinations[$slug]) || !matchesAny($tour['destination_text'], $patterns)) continue;
        $destinationId = (int)$destinations[$slug]['id'];
        if (isset($existingLinks[$tourId][$destinationId])) continue;
        $plannedDestinationLinks[] = [
            'tour_id' => $tourId,
            'tour' => $tour['title'],
            'destination_id' => $destinationId,
            'destination' => $destinations[$slug]['name'],
            'reason' => 'Matched tour content, route, or accommodation',
        ];
        $existingLinks[$tourId][$destinationId] = ['planned' => true];
    }
}

$storyRules = [
    'the-rise-and-fall-of-the-sky-palace' => ['~\bsigiriya\b~u'],
    'the-sitawaka-kingdom' => ['~\bsitawaka\b~u'],
    'saliya-and-asokamala' => ['~ranmasu uyana~u'],
    'the-golden-age-of-polonnaruwa' => ['~\bpolonnaruwa\b~u'],
    'the-princess-and-the-tsunami' => ['~magul maha viharaya|viharamahadevi~u'],
    'the-architecture-of-geoffrey-bawa' => ['~geoffrey bawa|blue water hotel~u'],
    'the-fall-of-the-kandyan-kingdom' => ['~temple of (?:the )?(?:sacred )?tooth|\bkandyan\b~u'],
    'the-queens-of-sri-lanka' => ['~magul maha viharaya|matriarch~u'],
    'the-great-elephant-gathering' => ['~\bminneriya\b~u'],
    'the-sacred-climb-of-adam-s-peak' => ['~adam(?:\x{2019}|\x{27}|s)?s? peak|sri pada~u'],
];

$stories = [];
foreach ($pdo->query('SELECT * FROM gallery_stories ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $story) {
    $stories[$story['slug']] = $story;
}

$storySelections = [];
foreach ($storyRules as $slug => $patterns) {
    if (!isset($stories[$slug])) continue;
    $selected = [];
    foreach ($tours as $tourId => $tour) {
        if (matchesAny($tour['search_text'], $patterns)) $selected[] = $tourId;
    }
    // A story with no confident match is left untouched rather than receiving
    // a merely thematic or speculative tour.
    if ($selected) $storySelections[$slug] = $selected;
}

$previousStories = $pdo->query('SELECT * FROM gallery_story_tours ORDER BY story_id, sort_order, id')->fetchAll(PDO::FETCH_ASSOC);
$previousDestinationJson = $pdo->query('SELECT id, selected_tours FROM destinations ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);

$rollback = [
    '-- Vandila tour/destination/story relationship rollback',
    'START TRANSACTION;',
    'DELETE FROM `gallery_story_tours`;',
];
foreach ($previousStories as $row) {
    $columns = ['id','story_id','title','category','duration','route','description','visits','price','cover_image','sort_order','created_at'];
    $values = array_map(static fn($column) => sqlValue($pdo, $row[$column]), $columns);
    $rollback[] = 'INSERT INTO `gallery_story_tours` (`' . implode('`,`', $columns) . '`) VALUES (' . implode(',', $values) . ');';
}
foreach ($plannedDestinationLinks as $link) {
    $rollback[] = 'DELETE FROM `tour_destinations_link` WHERE `tour_id`=' . (int)$link['tour_id'] . ' AND `destination_id`=' . (int)$link['destination_id'] . ';';
}
foreach ($previousDestinationJson as $row) {
    $rollback[] = 'UPDATE `destinations` SET `selected_tours`=' . sqlValue($pdo, $row['selected_tours']) . ' WHERE `id`=' . (int)$row['id'] . ';';
}
$rollback[] = 'COMMIT;';
$backupPath = $backupDir . '/tour-content-links-rollback-' . $stamp . '.sql';

if (!$dryRun) {
    file_put_contents($backupPath, implode(PHP_EOL, $rollback) . PHP_EOL);
    $pdo->beginTransaction();
    try {
        $nextOrderStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM tour_destinations_link WHERE tour_id = ?');
        $insertLink = $pdo->prepare('INSERT INTO tour_destinations_link (tour_id, destination_id, sort_order) VALUES (?, ?, ?)');
        foreach ($plannedDestinationLinks as $link) {
            $nextOrderStmt->execute([$link['tour_id']]);
            $insertLink->execute([$link['tour_id'], $link['destination_id'], (int)$nextOrderStmt->fetchColumn()]);
        }

        $updateDestination = $pdo->prepare('UPDATE destinations SET selected_tours = ? WHERE id = ?');
        $tourIdsStmt = $pdo->prepare('SELECT tour_id FROM tour_destinations_link WHERE destination_id = ? ORDER BY sort_order, tour_id');
        foreach ($destinations as $destination) {
            $tourIdsStmt->execute([(int)$destination['id']]);
            $ids = array_values(array_unique(array_map('intval', $tourIdsStmt->fetchAll(PDO::FETCH_COLUMN))));
            $updateDestination->execute([json_encode($ids), (int)$destination['id']]);
        }

        $deleteStoryTours = $pdo->prepare('DELETE FROM gallery_story_tours WHERE story_id = ?');
        $tourLookup = $pdo->prepare('SELECT * FROM tours WHERE id = ?');
        $insertStoryTour = $pdo->prepare("
            INSERT INTO gallery_story_tours
            (story_id,title,category,duration,route,description,visits,price,cover_image,sort_order)
            VALUES (?,?,?,?,?,?,?,?,?,?)
        ");
        foreach ($storySelections as $slug => $tourIds) {
            $storyId = (int)$stories[$slug]['id'];
            $deleteStoryTours->execute([$storyId]);
            foreach ($tourIds as $index => $tourId) {
                $tourLookup->execute([$tourId]);
                $tour = $tourLookup->fetch(PDO::FETCH_ASSOC);
                if (!$tour) continue;
                $description = trim((string)($tour['subtitle'] ?: $tour['overview']));
                $insertStoryTour->execute([
                    $storyId, $tour['title'], $tour['category'] ?: 'Featured', $tour['duration'] ?: 'Flexible',
                    $tour['location'] ?: 'Sri Lanka', substr($description ?: 'Explore this curated Vandila Tours experience.', 0, 220),
                    $tour['location'] ?: 'Sri Lanka', (float)$tour['price'], $tour['cover_image'] ?: 'assets/images/home.webp', $index,
                ]);
            }
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

$storyReport = [];
foreach ($storySelections as $slug => $tourIds) {
    $storyReport[] = [
        'story' => $stories[$slug]['topic'],
        'story_slug' => $slug,
        'tour_ids' => $tourIds,
        'tours' => array_map(static fn($id) => $tours[$id]['title'], $tourIds),
    ];
}

$report = [
    'mode' => $dryRun ? 'dry-run' : 'import',
    'generated_at' => date(DATE_ATOM),
    'summary' => [
        'tours_evaluated' => count($tours),
        'destinations_evaluated' => count($destinations),
        'destination_links_added' => count($plannedDestinationLinks),
        'stories_connected' => count($storySelections),
        'story_tour_links' => array_sum(array_map('count', $storySelections)),
        'stories_without_confident_tour' => count($stories) - count($storySelections),
    ],
    'destination_links_added' => $plannedDestinationLinks,
    'story_links' => $storyReport,
    'rollback_file' => $dryRun ? null : $backupPath,
];

$suffix = $dryRun ? '-dry-run' : '';
$jsonPath = $logDir . '/tour-content-link-report' . $suffix . '.json';
$textPath = $logDir . '/tour-content-link-report' . $suffix . '.txt';
file_put_contents($jsonPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

$lines = ['Vandila tour relationship report', 'Mode: ' . $report['mode'], 'Generated: ' . $report['generated_at'], ''];
foreach ($report['summary'] as $label => $value) $lines[] = str_replace('_', ' ', ucfirst($label)) . ': ' . $value;
$lines[] = '';
$lines[] = 'DESTINATION LINKS ADDED';
foreach ($plannedDestinationLinks as $link) $lines[] = '- ' . $link['tour'] . ' -> ' . $link['destination'];
$lines[] = '';
$lines[] = 'STORY LINKS';
foreach ($storyReport as $story) $lines[] = '- ' . $story['story'] . ': ' . implode('; ', $story['tours']);
file_put_contents($textPath, implode(PHP_EOL, $lines) . PHP_EOL);

echo json_encode($report['summary'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
if (!$dryRun) echo 'Rollback: ', $backupPath, PHP_EOL;
