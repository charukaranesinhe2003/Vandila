<?php
declare(strict_types=1);

/**
 * Import ../tours.md using the same field shapes as the admin editors.
 *
 * Dry run: php tools/import_tours_md.php --dry-run
 * Apply:   php tools/import_tours_md.php --apply
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../services/AIContentImporter/StructuredBlockParser.php';

$apply = in_array('--apply', $argv, true);
$sourcePath = __DIR__ . '/../../tours.md';

if (!is_file($sourcePath)) {
    fwrite(STDERR, "Unable to find tours.md at {$sourcePath}\n");
    exit(1);
}

$source = file_get_contents($sourcePath);
if ($source === false || trim($source) === '') {
    fwrite(STDERR, "tours.md is empty or unreadable.\n");
    exit(1);
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    return trim((string)preg_replace('/[^a-z0-9]+/', '-', $value), '-');
}

function normalized(string $value): string
{
    $value = strtolower(trim($value));
    return trim((string)preg_replace('/[^a-z0-9]+/', ' ', $value));
}

function boolValue($value, bool $default = false): int
{
    if ($value === null || $value === '') return $default ? 1 : 0;
    return in_array(strtolower(trim((string)$value)), ['1', 'true', 'yes', 'on'], true) ? 1 : 0;
}

function jsonEncode(array $value): string
{
    return (string)json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function jsonArray($value): array
{
    if (is_array($value)) return $value;
    $decoded = json_decode(trim((string)$value), true);
    return is_array($decoded) ? $decoded : [];
}

function textList($value): array
{
    if (is_array($value)) return array_values(array_filter(array_map('trim', $value), 'strlen'));
    $parts = preg_split('/\R\s*\R+/', trim((string)$value)) ?: [];
    $items = [];
    foreach ($parts as $part) {
        $part = trim((string)preg_replace('/^\s*[-*•]+\s*/u', '', $part));
        if ($part !== '') $items[] = $part;
    }
    return $items;
}

function parseBlocks(string $source): array
{
    preg_match_all('/=== VANDILA_CONTENT_START ===.*?=== VANDILA_CONTENT_END ===/is', $source, $matches);
    $blocks = [];
    foreach ($matches[0] as $rawBlock) {
        $parsed = StructuredBlockParser::parse($rawBlock);
        if (!$parsed['entity_type']) throw new RuntimeException('A structured block has no entity type.');
        $blocks[] = $parsed;
    }
    return $blocks;
}

function parseHotels(string $source): array
{
    $prefix = preg_split('/=== VANDILA_CONTENT_START ===/', $source, 2)[0] ?? '';
    preg_match_all('/^\d+\.\s+(.+?)\R(.*?)(?=^\d+\.\s+|\z)/ms', trim($prefix), $matches, PREG_SET_ORDER);
    $hotels = [];

    foreach ($matches as $match) {
        $name = trim($match[1]);
        $body = trim($match[2]);
        if (!preg_match('/^Basic Info:\s*Type:\s*([^|]+)\|\s*Tier:\s*([^|]+)\|\s*Meal Plan:\s*([^|]+)\|\s*Check-in:\s*([^|]+)\|\s*Check-out:\s*([^|\r\n]+)(?:\|\s*Cancel Policy:\s*([^\r\n]+))?/mi', $body, $basic)) {
            throw new RuntimeException("Could not parse hotel basics for {$name}");
        }
        if (!preg_match('/^Location:\s*([^|]+)\|\s*City:\s*([^|]+)\|\s*Country:\s*([^|]+)\|\s*Lat:\s*([-0-9.]+)\s*\|\s*Lng:\s*([-0-9.]+)/mi', $body, $location)) {
            throw new RuntimeException("Could not parse hotel location for {$name}");
        }
        if (!preg_match('/^Descriptions:\s*Short:\s*(.*?)\s+Full:\s*(.+)$/mi', $body, $descriptions)) {
            throw new RuntimeException("Could not parse hotel descriptions for {$name}");
        }
        preg_match('/^Amenities:\s*(.+)$/mi', $body, $amenityMatch);
        $amenities = [];
        if (!empty($amenityMatch[1])) {
            $amenities = array_values(array_filter(array_map(
                static fn($item) => rtrim(trim($item), '.'),
                explode(',', trim($amenityMatch[1]))
            ), 'strlen'));
        }

        preg_match_all('/^([^\r\n]+?):[ \t]*Tier:[ \t]*([^|\r\n]+)\|[ \t]*Price:[ \t]*\$([0-9.]+)[ \t]*\|[ \t]*Max Guests:[ \t]*(\d+)([^\r\n]*)\r?$/mi', $body, $roomMatches, PREG_SET_ORDER);
        $rooms = [];
        foreach ($roomMatches as $room) {
            $note = trim($room[5]);
            $note = trim($note, " \t\n\r\0\x0B()");
            $rooms[] = [
                'room_name' => trim($room[1]),
                'tier' => strtolower(trim($room[2])),
                'price_per_night' => (float)$room[3],
                'max_occupancy' => (int)$room[4],
                'note' => $note,
            ];
        }
        if (!$rooms) throw new RuntimeException("No rooms found for {$name}");

        $hotels[] = [
            'name' => $name,
            'type' => strtolower(trim($basic[1])),
            'tier' => strtolower(trim($basic[2])),
            'meal_plan' => trim($basic[3]),
            'check_in_time' => trim($basic[4]),
            'check_out_time' => trim($basic[5]),
            'cancellation_policy' => isset($basic[6]) ? trim($basic[6]) : '',
            'location_name' => trim($location[1]),
            'city' => trim($location[2]),
            'country' => trim($location[3]),
            'latitude' => (float)$location[4],
            'longitude' => (float)$location[5],
            'short_description' => trim($descriptions[1]),
            'full_description' => trim($descriptions[2]),
            'amenities' => $amenities,
            'rooms' => $rooms,
        ];
    }
    return $hotels;
}

function findId(PDO $pdo, string $table, string $identityColumn, string $identity, string $seedKey, array $aliases = []): ?int
{
    $stmt = $pdo->prepare("SELECT id FROM `{$table}` WHERE seed_key = ? LIMIT 1");
    $stmt->execute([$seedKey]);
    $id = $stmt->fetchColumn();
    if ($id) return (int)$id;

    $values = array_values(array_unique(array_merge([$identity], $aliases)));
    $stmt = $pdo->prepare("SELECT id FROM `{$table}` WHERE LOWER(`{$identityColumn}`) = LOWER(?) LIMIT 1");
    foreach ($values as $value) {
        $stmt->execute([$value]);
        $id = $stmt->fetchColumn();
        if ($id) return (int)$id;
    }
    return null;
}

function writeRow(PDO $pdo, string $table, array $data, ?int $id): int
{
    if ($id) {
        $sets = implode(', ', array_map(static fn($column) => "`{$column}` = :{$column}", array_keys($data)));
        $data['__id'] = $id;
        $pdo->prepare("UPDATE `{$table}` SET {$sets} WHERE id = :__id")->execute($data);
        return $id;
    }
    $columns = array_keys($data);
    $names = implode(', ', array_map(static fn($column) => "`{$column}`", $columns));
    $params = implode(', ', array_map(static fn($column) => ":{$column}", $columns));
    $pdo->prepare("INSERT INTO `{$table}` ({$names}) VALUES ({$params})")->execute($data);
    return (int)$pdo->lastInsertId();
}

function hotelAliases(string $name): array
{
    return match ($name) {
        'Amaya Lake (Dambulla)' => ['Amaya Lake', 'Amaya Lake Dambulla'],
        'Amaya Hills (Kandy)' => ['Amaya Hills', 'Amaya Hills Kandy'],
        'Amaya Beach (Passikudha)' => ['Amaya Beach Passikudha', 'Amaya Beach'],
        default => [],
    };
}

function roomAliases(string $name): array
{
    return match ($name) {
        'Deluxe Room' => ['Deluxe'],
        'Duplex Villa (2-BR)' => ['Duplex Villa'],
        'Cinnamon/Forest Pool Villa' => ['Pool Villa'],
        'Standard A/C Room' => ['Standard A/C'],
        'Ocean Premier Room' => ['Ocean Premier'],
        'Studio / Penthouse Suite' => ['Studio'],
        default => [],
    };
}

function findHotelRoomId(PDO $pdo, int $hotelId, string $roomName, string $seedKey): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM hotel_rooms WHERE seed_key = ? LIMIT 1');
    $stmt->execute([$seedKey]);
    $id = $stmt->fetchColumn();
    if ($id) return (int)$id;

    $stmt = $pdo->prepare('SELECT id FROM hotel_rooms WHERE hotel_id = ? AND LOWER(room_name) = LOWER(?) LIMIT 1');
    foreach (array_merge([$roomName], roomAliases($roomName)) as $candidate) {
        $stmt->execute([$hotelId, $candidate]);
        $id = $stmt->fetchColumn();
        if ($id) return (int)$id;
    }
    return null;
}

function overviewFromFields(array $fields, array $itinerary): string
{
    $parts = [];
    if (!empty($fields['subtitle'])) $parts[] = rtrim(trim($fields['subtitle']), '.') . '.';
    if (!empty($itinerary[0]['description'])) $parts[] = trim((string)$itinerary[0]['description']);
    if (!$parts && !empty($fields['title'])) $parts[] = 'A curated journey: ' . trim($fields['title']) . '.';
    return implode(' ', $parts);
}

$blocks = parseBlocks($source);
$hotels = parseHotels($source);
$byType = [];
foreach ($blocks as $block) $byType[$block['entity_type']][] = $block;

$expected = [
    'hotels' => count($hotels),
    'rooms' => array_sum(array_map(static fn($hotel) => count($hotel['rooms']), $hotels)),
    'destinations' => count($byType['destination'] ?? []),
    'places' => count($byType['place'] ?? []) + count($byType['activity'] ?? []),
    'stories' => count($byType['story'] ?? []),
    'tours' => count($byType['tour'] ?? []),
];

echo ($apply ? 'APPLY' : 'DRY RUN') . " tours.md import\n";
foreach ($expected as $label => $count) echo str_pad($label, 14) . $count . "\n";

if (!$apply) {
    echo "No database changes made. Run with --apply after reviewing the counts.\n";
    exit(0);
}

$summary = ['inserted' => [], 'updated' => [], 'deleted_rooms' => 0, 'deactivated_rooms' => 0, 'generated_overviews' => 0, 'generated_story_bodies' => 0];
$track = static function (string $entity, bool $inserted) use (&$summary): void {
    $bucket = $inserted ? 'inserted' : 'updated';
    $summary[$bucket][$entity] = ($summary[$bucket][$entity] ?? 0) + 1;
};

try {
    $tierType = (string)$pdo->query("SHOW COLUMNS FROM hotel_rooms LIKE 'tier'")->fetch(PDO::FETCH_ASSOC)['Type'];
    $optionTierType = (string)$pdo->query("SHOW COLUMNS FROM tour_hotel_options LIKE 'tier'")->fetch(PDO::FETCH_ASSOC)['Type'];
    if (stripos($tierType, "'standard'") === false || stripos($optionTierType, "'standard'") === false) {
        $migration = file_get_contents(__DIR__ . '/../database/migrations/2026_07_20_tours_md_import_support.sql');
        if ($migration === false) throw new RuntimeException('Room tier migration is missing.');
        $pdo->exec($migration);
    }

    $pdo->beginTransaction();

    $hotelIds = [];
    $hotelRoomIds = [];
    foreach ($hotels as $hotel) {
        $seedKey = 'tours_md:hotel:' . slugify($hotel['name']);
        $id = findId($pdo, 'hotels', 'name', $hotel['name'], $seedKey, hotelAliases($hotel['name']));
        $isInsert = !$id;
        $data = [
            'name' => $hotel['name'], 'slug' => slugify($hotel['name']), 'type' => $hotel['type'], 'tier' => $hotel['tier'],
            'location_name' => $hotel['location_name'], 'address' => $hotel['location_name'], 'city' => $hotel['city'], 'country' => $hotel['country'],
            'check_in_time' => $hotel['check_in_time'], 'check_out_time' => $hotel['check_out_time'], 'meal_plan' => $hotel['meal_plan'],
            'cancellation_policy' => $hotel['cancellation_policy'], 'latitude' => $hotel['latitude'], 'longitude' => $hotel['longitude'],
            'short_description' => $hotel['short_description'], 'full_description' => $hotel['full_description'], 'amenities' => jsonEncode($hotel['amenities']),
            'is_active' => 1, 'publication_status' => 'draft', 'verification_status' => 'pending', 'seed_key' => $seedKey,
        ];
        $id = writeRow($pdo, 'hotels', $data, $id);
        $track('hotels', $isInsert);
        foreach (array_merge([$hotel['name']], hotelAliases($hotel['name'])) as $alias) $hotelIds[normalized($alias)] = $id;

        $keptRoomIds = [];
        foreach ($hotel['rooms'] as $index => $room) {
            $roomSeedKey = $seedKey . ':room:' . slugify($room['room_name']);
            $roomId = findHotelRoomId($pdo, $id, $room['room_name'], $roomSeedKey);
            $roomInsert = !$roomId;
            $details = $room['note'] !== '' ? [['label' => 'Occupancy note', 'value' => $room['note']]] : [];
            $roomData = [
                'hotel_id' => $id, 'room_name' => $room['room_name'], 'room_type' => '', 'tier' => $room['tier'],
                'capacity_adults' => $room['max_occupancy'], 'capacity_children' => 0, 'max_occupancy' => $room['max_occupancy'],
                'bed_count' => str_contains($room['room_name'], '2-BR') ? 2 : 1, 'rooms_available' => 1,
                'price_per_night' => $room['price_per_night'], 'currency' => 'USD', 'amenities' => '[]', 'details_json' => jsonEncode($details),
                'is_active' => 1, 'sort_order' => $index, 'source_status' => 'generated_pending', 'seed_key' => $roomSeedKey,
            ];
            $roomId = writeRow($pdo, 'hotel_rooms', $roomData, $roomId);
            $track('rooms', $roomInsert);
            $keptRoomIds[] = $roomId;
            $hotelRoomIds[$id][] = $roomId;
        }

        $existingStmt = $pdo->prepare('SELECT id FROM hotel_rooms WHERE hotel_id = ?');
        $existingStmt->execute([$id]);
        foreach (array_map('intval', $existingStmt->fetchAll(PDO::FETCH_COLUMN)) as $existingRoomId) {
            if (in_array($existingRoomId, $keptRoomIds, true)) continue;
            $refStmt = $pdo->prepare('SELECT COUNT(*) FROM tour_hotel_options WHERE room_id = ?');
            $refStmt->execute([$existingRoomId]);
            if ((int)$refStmt->fetchColumn() > 0) {
                $pdo->prepare('UPDATE hotel_rooms SET is_active = 0 WHERE id = ?')->execute([$existingRoomId]);
                $summary['deactivated_rooms']++;
            } else {
                $pdo->prepare('DELETE FROM hotel_rooms WHERE id = ?')->execute([$existingRoomId]);
                $summary['deleted_rooms']++;
            }
        }
    }

    $destinationIds = [];
    foreach ($byType['destination'] ?? [] as $block) {
        $f = $block['fields'];
        $name = trim((string)$f['name']);
        $seedKey = 'tours_md:destination:' . slugify($name);
        $id = findId($pdo, 'destinations', 'name', $name, $seedKey);
        $isInsert = !$id;
        $data = [
            'slug' => slugify($name), 'name' => $name, 'header_text' => trim((string)($f['header_text'] ?? '')),
            'description' => trim((string)($f['description'] ?? '')), 'region' => trim((string)($f['region'] ?? '')),
            'category' => trim((string)($f['category'] ?? '')), 'best_for' => trim((string)($f['best_for'] ?? '')),
            'quote_text' => trim((string)($f['quote_text'] ?? '')), 'quote_credit' => trim((string)($f['quote_credit'] ?? '')),
            'spotlight_title' => trim((string)($f['spotlight_title'] ?? '')), 'spotlight_description' => trim((string)($f['spotlight_description'] ?? '')),
            'stat_one_value' => trim((string)($f['stat_one_value'] ?? '')), 'stat_one_label' => trim((string)($f['stat_one_label'] ?? '')),
            'stat_two_value' => trim((string)($f['stat_two_value'] ?? '')), 'stat_two_label' => trim((string)($f['stat_two_label'] ?? '')),
            'stat_three_value' => trim((string)($f['stat_three_value'] ?? '')), 'stat_three_label' => trim((string)($f['stat_three_label'] ?? '')),
            'seed_key' => $seedKey,
        ];
        $id = writeRow($pdo, 'destinations', $data, $id);
        $track('destinations', $isInsert);
        $destinationIds[normalized($name)] = $id;
    }

    $tourDestinationNames = [];
    foreach ($byType['tour'] ?? [] as $block) {
        foreach (array_filter(array_map('trim', explode(',', (string)($block['fields']['destination_names'] ?? '')))) as $name) {
            $tourDestinationNames[$name] = true;
        }
    }
    foreach (array_keys($tourDestinationNames) as $name) {
        $key = normalized($name);
        if (isset($destinationIds[$key])) continue;
        $seedKey = 'tours_md:destination-link:' . slugify($name);
        $id = findId($pdo, 'destinations', 'name', $name, $seedKey);
        $isInsert = !$id;
        $data = [
            'slug' => slugify($name), 'name' => $name,
            'description' => "Explore {$name} through the curated tours in this collection.",
            'category' => 'Tour destination', 'verification_status' => 'pending', 'seed_key' => $seedKey,
        ];
        $id = writeRow($pdo, 'destinations', $data, $id);
        $track('destination_links', $isInsert);
        $destinationIds[$key] = $id;
    }

    $placeIds = [];
    foreach (array_merge($byType['place'] ?? [], $byType['activity'] ?? []) as $block) {
        $f = $block['fields'];
        $name = trim((string)$f['name']);
        $seedKey = 'tours_md:place:' . slugify($name);
        $id = findId($pdo, 'places', 'name', $name, $seedKey);
        $isInsert = !$id;
        $short = trim((string)($f['short_description'] ?? ''));
        $full = trim((string)($f['full_description'] ?? '')) ?: $short;
        $data = [
            'name' => $name, 'type' => trim((string)($f['type'] ?? ($block['entity_type'] === 'activity' ? 'activity' : 'visit'))),
            'place_label' => trim((string)($f['place_label'] ?? '')), 'short_description' => $short, 'full_description' => $full,
            'latitude' => ($f['latitude'] ?? '') !== '' ? (float)$f['latitude'] : null,
            'longitude' => ($f['longitude'] ?? '') !== '' ? (float)$f['longitude'] : null,
            'estimated_duration' => trim((string)($f['estimated_duration'] ?? '')), 'highlight_label' => trim((string)($f['highlight_label'] ?? '')),
            'activities' => '[]', 'is_active' => boolValue($f['is_active'] ?? null, true), 'seed_key' => $seedKey,
        ];
        $id = writeRow($pdo, 'places', $data, $id);
        $track('places', $isInsert);
        $placeIds[normalized($name)] = $id;
    }

    // Every tour uses the same real, selectable global endpoint requested by
    // the administrator. Keep this outside the tours.md-owned place namespace.
    $airportName = 'Bandaranaike International Airport (BIA)';
    $airportSeedKey = 'admin_route_endpoint:bandaranaike-international-airport';
    $airportId = findId(
        $pdo,
        'places',
        'name',
        $airportName,
        $airportSeedKey,
        ['Bandaranaike International Airport', 'Bandaranayaka International Airport']
    );
    $airportInsert = !$airportId;
    $airportId = writeRow($pdo, 'places', [
        'name' => $airportName,
        'type' => 'other',
        'place_label' => 'Arrival & Departure',
        'short_description' => 'Sri Lanka international airport arrival and departure point for every tour.',
        'full_description' => 'Bandaranaike International Airport is the shared arrival and departure point for all Vandila tour routes.',
        'latitude' => 7.180756,
        'longitude' => 79.884117,
        'estimated_duration' => 'Airport transfer',
        'highlight_label' => 'Tour Start & Finish',
        'activities' => '[]',
        'is_active' => 1,
        'seed_key' => $airportSeedKey,
    ], $airportId);
    $track('route_endpoints', $airportInsert);
    foreach ([$airportName, 'Bandaranaike International Airport', 'Bandaranayaka International Airport', 'BIA'] as $alias) {
        $placeIds[normalized($alias)] = $airportId;
    }

    $categoryIds = [];
    foreach ($byType['tour'] ?? [] as $block) {
        $name = trim((string)($block['fields']['category'] ?? ''));
        if ($name === '') continue;
        $key = normalized($name);
        if (isset($categoryIds[$key])) continue;
        $stmt = $pdo->prepare('SELECT id FROM tour_categories WHERE LOWER(name) = LOWER(?) LIMIT 1');
        $stmt->execute([$name]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            $order = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM tour_categories')->fetchColumn();
            $id = writeRow($pdo, 'tour_categories', ['name' => $name, 'slug' => slugify($name), 'icon_class' => 'fas fa-map-marked-alt', 'sort_order' => $order, 'is_active' => 1], null);
            $track('categories', true);
        }
        $categoryIds[$key] = (int)$id;
    }

    $tourIds = [];
    foreach ($byType['tour'] ?? [] as $block) {
        $f = $block['fields'];
        $title = trim((string)$f['title']);
        $seedKey = 'tours_md:tour:' . slugify($title);
        $id = findId($pdo, 'tours', 'title', $title, $seedKey);
        $isInsert = !$id;
        $itinerary = jsonArray($f['itinerary'] ?? '[]');
        foreach ($itinerary as $index => &$day) if (is_array($day)) $day['day'] = $index + 1;
        unset($day);
        $overview = trim((string)($f['overview'] ?? ''));
        if ($overview === '') {
            $overview = overviewFromFields($f, $itinerary);
            $summary['generated_overviews']++;
        }
        $category = trim((string)($f['category'] ?? ''));
        $childRaw = trim((string)($f['child_price'] ?? ''));
        $price = (float)($f['price'] ?? 0);
        $data = [
            'slug' => slugify($title), 'title' => $title, 'subtitle' => trim((string)($f['subtitle'] ?? '')),
            'location' => trim((string)($f['location'] ?? '')), 'price' => $price, 'currency' => 'LKR',
            'child_price' => $childRaw === '' ? $price : (float)$childRaw, 'child_price_same_as_adult' => $childRaw === '' ? 1 : 0,
            'group_size' => trim((string)($f['group_size'] ?? '')), 'start_end_location' => $airportName . ' / ' . $airportName,
            'transport' => trim((string)($f['transport'] ?? '')), 'best_time_to_visit' => trim((string)($f['best_time_to_visit'] ?? '')),
            'duration' => trim((string)($f['duration'] ?? '')), 'nights' => trim((string)($f['nights'] ?? '')), 'overview' => $overview,
            'highlights' => jsonEncode(textList($f['highlights'] ?? '')), 'itinerary' => jsonEncode($itinerary),
            'inclusions' => jsonEncode(textList($f['inclusions'] ?? '')), 'exclusions' => jsonEncode(textList($f['exclusions'] ?? '')),
            'important_info' => '[]', 'fixed_dates' => '[]', 'gallery_images' => '[]',
            'category' => $category, 'category_id' => $categoryIds[normalized($category)] ?? null,
            'tour_type' => trim((string)($f['tour_type'] ?? '')), 'badge_label' => trim((string)($f['badge_label'] ?? '')),
            'is_popular' => boolValue($f['is_popular'] ?? null), 'is_best_seller' => boolValue($f['is_best_seller'] ?? null),
            'default_pickup_location' => $airportName,
            'publication_status' => 'published', 'seed_key' => $seedKey, 'seeded_at' => date('Y-m-d H:i:s'),
        ];
        $id = writeRow($pdo, 'tours', $data, $id);
        $track('tours', $isInsert);
        $tourIds[normalized($title)] = $id;

        $pdo->prepare('DELETE FROM tour_destinations_link WHERE tour_id = ?')->execute([$id]);
        $destinationLinkStmt = $pdo->prepare('INSERT INTO tour_destinations_link (tour_id, destination_id, sort_order) VALUES (?, ?, ?)');
        foreach (array_values(array_filter(array_map('trim', explode(',', (string)($f['destination_names'] ?? ''))))) as $index => $name) {
            $destinationId = $destinationIds[normalized($name)] ?? null;
            if ($destinationId) $destinationLinkStmt->execute([$id, $destinationId, $index]);
        }

        $pdo->prepare('DELETE FROM tour_hotel_options WHERE tour_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM tour_places WHERE tour_id = ?')->execute([$id]);
        $routeStmt = $pdo->prepare('INSERT INTO tour_places (tour_id, place_id, place_name, place_type, latitude, longitude, nights, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $hotelOptionStmt = $pdo->prepare('INSERT INTO tour_hotel_options (tour_id, tour_place_id, hotel_id, room_id, nights, meal_plan, option_label, tier, sort_order, is_default, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $routes = jsonArray($f['route_places'] ?? '[]');
        $airportAliases = array_map('normalized', [$airportName, 'Bandaranaike International Airport', 'Bandaranayaka International Airport', 'BIA']);
        $routes = array_values(array_filter($routes, static function ($route) use ($airportAliases): bool {
            return !is_array($route) || !in_array(normalized((string)($route['place_name'] ?? '')), $airportAliases, true);
        }));
        array_unshift($routes, ['place_name' => $airportName, 'place_type' => 'other', 'nights' => 0]);
        $routes[] = ['place_name' => $airportName, 'place_type' => 'other', 'nights' => 0];

        foreach ($routes as $index => $route) {
            if (!is_array($route)) continue;
            $placeName = trim((string)($route['place_name'] ?? ''));
            if ($placeName === '') continue;
            $placeType = strtolower(trim((string)($route['place_type'] ?? 'visit')));
            $nights = max(0, (int)($route['nights'] ?? 0));
            $globalPlaceId = $placeIds[normalized($placeName)] ?? null;
            $lat = $lng = null;
            if ($globalPlaceId) {
                $coordStmt = $pdo->prepare('SELECT latitude, longitude, type FROM places WHERE id = ?');
                $coordStmt->execute([$globalPlaceId]);
                $coords = $coordStmt->fetch(PDO::FETCH_ASSOC) ?: [];
                $lat = $coords['latitude'] ?? null;
                $lng = $coords['longitude'] ?? null;
                if ($placeType !== 'hotel' && !empty($coords['type'])) $placeType = $coords['type'];
            }
            $routeStmt->execute([$id, $globalPlaceId, $placeName, $placeType, $lat, $lng, $nights, $index]);
            $tourPlaceId = (int)$pdo->lastInsertId();

            if ($placeType === 'hotel') {
                $hotelId = $hotelIds[normalized($placeName)] ?? null;
                if (!$hotelId) throw new RuntimeException("Unresolved route hotel '{$placeName}' in '{$title}'");
                $roomIds = $hotelRoomIds[$hotelId] ?? [];
                if (!$roomIds) throw new RuntimeException("No rooms available for route hotel '{$placeName}'");
                $hotelStmt = $pdo->prepare('SELECT meal_plan, tier FROM hotels WHERE id = ?');
                $hotelStmt->execute([$hotelId]);
                $hotelMeta = $hotelStmt->fetch(PDO::FETCH_ASSOC) ?: [];
                foreach ($roomIds as $roomIndex => $roomId) {
                    $roomStmt = $pdo->prepare('SELECT room_name, tier FROM hotel_rooms WHERE id = ?');
                    $roomStmt->execute([$roomId]);
                    $roomMeta = $roomStmt->fetch(PDO::FETCH_ASSOC) ?: [];
                    $hotelOptionStmt->execute([
                        $id, $tourPlaceId, $hotelId, $roomId, $nights, $hotelMeta['meal_plan'] ?? '',
                        $placeName . ' - ' . ($roomMeta['room_name'] ?? 'Room'), $roomMeta['tier'] ?? ($hotelMeta['tier'] ?? 'gold'),
                        $roomIndex, $roomIndex === 0 ? 1 : 0,
                    ]);
                }
            }
        }
    }

    foreach ($byType['story'] ?? [] as $index => $block) {
        $f = $block['fields'];
        $topic = trim((string)$f['topic']);
        $stmt = $pdo->prepare('SELECT id FROM gallery_stories WHERE LOWER(topic) = LOWER(?) LIMIT 1');
        $stmt->execute([$topic]);
        $id = $stmt->fetchColumn();
        $isInsert = !$id;
        $introBody = trim((string)($f['intro_body'] ?? ''));
        if ($introBody === '') $introBody = trim((string)($f['content_body'] ?? ''));
        if ($introBody === '') {
            $introBody = trim((string)($f['description'] ?? ''));
            $summary['generated_story_bodies']++;
        }
        $data = [
            'slug' => slugify($topic), 'topic' => $topic, 'subtitle' => trim((string)($f['subtitle'] ?? '')),
            'description' => trim((string)($f['description'] ?? '')), 'best_for' => trim((string)($f['best_for'] ?? '')),
            'cover_image' => '', 'banner_image' => '', 'category' => trim((string)($f['category'] ?? '')),
            'intro_title' => trim((string)($f['intro_title'] ?? '')), 'intro_body' => $introBody,
            'quote_text' => trim((string)($f['quote_text'] ?? '')), 'quote_image' => '', 'cta_label' => '', 'cta_image' => '',
            'photo_count' => 0, 'sort_order' => $index * 10,
        ];
        writeRow($pdo, 'gallery_stories', $data, $id ? (int)$id : null);
        $track('stories', $isInsert);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Import failed: {$e->getMessage()}\n");
    exit(1);
}

$validation = [];
foreach ([
    'hotels' => "SELECT COUNT(*) FROM hotels WHERE seed_key LIKE 'tours_md:hotel:%'",
    'rooms' => "SELECT COUNT(*) FROM hotel_rooms WHERE seed_key LIKE 'tours_md:hotel:%:room:%' AND is_active = 1",
    'destinations' => "SELECT COUNT(*) FROM destinations WHERE seed_key LIKE 'tours_md:destination:%'",
    'places' => "SELECT COUNT(*) FROM places WHERE seed_key LIKE 'tours_md:place:%'",
    'tours' => "SELECT COUNT(*) FROM tours WHERE seed_key LIKE 'tours_md:tour:%'",
    'stories' => "SELECT COUNT(*) FROM gallery_stories WHERE topic IN (" . implode(',', array_fill(0, count($byType['story'] ?? []), '?')) . ")",
] as $label => $sql) {
    $stmt = $pdo->prepare($sql);
    if ($label === 'stories') $stmt->execute(array_map(static fn($block) => $block['fields']['topic'], $byType['story'] ?? []));
    else $stmt->execute();
    $validation[$label] = (int)$stmt->fetchColumn();
}
$validation['tour_routes'] = (int)$pdo->query("SELECT COUNT(*) FROM tour_places tp JOIN tours t ON t.id=tp.tour_id WHERE t.seed_key LIKE 'tours_md:tour:%'")->fetchColumn();
$validation['hotel_options'] = (int)$pdo->query("SELECT COUNT(*) FROM tour_hotel_options o JOIN tours t ON t.id=o.tour_id WHERE t.seed_key LIKE 'tours_md:tour:%'")->fetchColumn();
$validation['destination_links'] = (int)$pdo->query("SELECT COUNT(*) FROM tour_destinations_link l JOIN tours t ON t.id=l.tour_id WHERE t.seed_key LIKE 'tours_md:tour:%'")->fetchColumn();

echo "Import committed.\n";
echo json_encode(['changes' => $summary, 'validation' => $validation], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
