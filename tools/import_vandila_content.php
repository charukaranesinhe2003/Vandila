<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../services/AIContentImporter/StructuredBlockParser.php';
require_once __DIR__ . '/../services/AIContentImporter/EntitySchemaRegistry.php';
require_once __DIR__ . '/../services/AIContentImporter/TypeConverter.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$sourcePath = $argv[1] ?? '';
if ($sourcePath === '' || !is_file($sourcePath)) {
    fwrite(STDERR, "Usage: php tools/import_vandila_content.php <content-file>\n");
    exit(1);
}

function contentSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    return trim((string)$value, '-') ?: 'content';
}

function convertedFields(array $parsed): array
{
    $schema = EntitySchemaRegistry::getSchema($parsed['entity_type']);
    if (!$schema) {
        throw new RuntimeException('Unsupported entity type: ' . $parsed['entity_type']);
    }

    $fields = [];
    foreach ($parsed['fields'] as $name => $value) {
        if (!isset($schema['fields'][$name])) {
            $fields[$name] = trim((string)$value);
            continue;
        }
        $fields[$name] = TypeConverter::convert((string)$value, $schema['fields'][$name]);
    }
    return $fields;
}

function jsonList($value): string
{
    if (is_string($value)) {
        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            $value = $decoded;
        } else {
            $value = preg_split('/\R+/', $value) ?: [];
        }
    }
    $value = is_array($value) ? $value : [];
    $value = array_values(array_filter(array_map(static fn($item) => trim((string)$item), $value), static fn($item) => $item !== ''));
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function entityImage(string $entity, string $name): string
{
    $images = [
        'destination:yala-the-deep-south' => 'assets/images/gallery/gal-leopard-local.webp',
        'destination:ella-the-high-country' => 'assets/images/stories/exp-ella.webp',
        'place:yala-national-park' => 'assets/images/gallery/gal-leopard-local.webp',
        'place:nine-arch-bridge' => 'assets/images/tours/ella_bridge.png',
        'place:dambulla-royal-cave-temple' => 'assets/images/gallery/gal-dambulla.webp',
        'place:mirissa-beach' => 'assets/images/gallery/gal-mirissa.webp',
        'story:the-great-elephant-gathering' => 'assets/images/gallery/gal-elephants-local.webp',
        'story:the-sacred-climb-of-adam-s-peak' => 'assets/images/gallery/gal-hero.webp',
        'tour:the-wild-south-coast-expedition' => 'assets/images/tours/yala_leopard.png',
        'tour:peaks-trains-and-tea-trails' => 'assets/images/tours/ella_bridge.png',
        'tour:the-ultimate-nature-culture-circuit' => 'assets/images/gallery/gal-elephants-local.webp',
    ];
    return $images[$entity . ':' . contentSlug($name)] ?? 'assets/images/home.webp';
}

function findDestinationId(PDO $pdo, string $name): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM destinations WHERE LOWER(name) = LOWER(?) OR LOWER(name) LIKE LOWER(?) ORDER BY (LOWER(name) = LOWER(?)) DESC, id ASC LIMIT 1');
    $stmt->execute([$name, $name . '%', $name]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : null;
}

function inferDestinationId(PDO $pdo, string $label): ?int
{
    $needles = [
        'Yala' => 'Yala & The Deep South',
        'Mirissa' => 'Yala & The Deep South',
        'Ella' => 'Ella & The High Country',
        'Nine Arch' => 'Ella & The High Country',
        'Galle' => 'Galle',
        'Kalutara' => 'Kalutara',
        'Royal Palms' => 'Kalutara',
        'Nuwara Eliya' => 'Nuwara Eliya',
        'Grand Hotel' => 'Nuwara Eliya',
        'Kandy' => 'Kandy',
        'Temple of the Sacred Tooth' => 'Kandy',
        'Amaya Hills' => 'Kandy',
        'Dambulla' => 'Dambulla',
        'Amaya Lake' => 'Dambulla',
    ];
    foreach ($needles as $needle => $destinationName) {
        if (preg_match('/\b' . preg_quote($needle, '/') . '\b/i', $label)) return findDestinationId($pdo, $destinationName);
    }
    return findDestinationId($pdo, $label);
}

function categoryIcon(string $name): string
{
    $lower = strtolower($name);
    if (strpos($lower, 'wild') !== false) return 'fas fa-paw';
    if (strpos($lower, 'beach') !== false) return 'fas fa-umbrella-beach';
    if (strpos($lower, 'culture') !== false || strpos($lower, 'cultural') !== false) return 'fas fa-landmark';
    if (strpos($lower, 'nature') !== false) return 'fas fa-leaf';
    return 'fas fa-map-marked-alt';
}

$raw = file_get_contents($sourcePath);
if ($raw === false) throw new RuntimeException('Unable to read content file.');
preg_match_all('/=== VANDILA_CONTENT_START ===.*?=== VANDILA_CONTENT_END ===/s', $raw, $matches);
if (empty($matches[0])) throw new RuntimeException('No VANDILA_CONTENT blocks found.');

$records = [];
foreach ($matches[0] as $block) {
    $parsed = StructuredBlockParser::parse($block);
    if (($parsed['operation'] ?? '') !== 'create') continue;
    $records[] = ['entity' => $parsed['entity_type'], 'fields' => convertedFields($parsed)];
}

$summary = ['destination' => 0, 'place' => 0, 'story' => 0, 'tour' => 0];
$airportName = 'Bandaranaike International Airport (BIA)';

$pdo->beginTransaction();
try {
    foreach ($records as $record) {
        if ($record['entity'] !== 'destination') continue;
        $f = $record['fields'];
        $slug = contentSlug((string)$f['name']);
        $image = entityImage('destination', (string)$f['name']);
        $sql = "INSERT INTO destinations
            (slug, name, header_text, description, region, category, best_for, image_url, hero_image, banner_image,
             quote_text, quote_credit, spotlight_title, spotlight_description, stat_one_value, stat_one_label,
             stat_two_value, stat_two_label, stat_three_value, stat_three_label, seed_key)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE name=VALUES(name), header_text=VALUES(header_text), description=VALUES(description),
             region=VALUES(region), category=VALUES(category), best_for=VALUES(best_for), image_url=VALUES(image_url),
             hero_image=VALUES(hero_image), banner_image=VALUES(banner_image), quote_text=VALUES(quote_text),
             quote_credit=VALUES(quote_credit), spotlight_title=VALUES(spotlight_title),
             spotlight_description=VALUES(spotlight_description), stat_one_value=VALUES(stat_one_value),
             stat_one_label=VALUES(stat_one_label), stat_two_value=VALUES(stat_two_value),
             stat_two_label=VALUES(stat_two_label), stat_three_value=VALUES(stat_three_value),
             stat_three_label=VALUES(stat_three_label), seed_key=VALUES(seed_key)";
        $pdo->prepare($sql)->execute([
            $slug, $f['name'], $f['header_text'] ?? null, $f['description'] ?? null, $f['region'] ?? null,
            $f['category'] ?? null, $f['best_for'] ?? null, $image, $image, $image, $f['quote_text'] ?? null,
            $f['quote_credit'] ?? null, $f['spotlight_title'] ?? null, $f['spotlight_description'] ?? null,
            $f['stat_one_value'] ?? null, $f['stat_one_label'] ?? null, $f['stat_two_value'] ?? null,
            $f['stat_two_label'] ?? null, $f['stat_three_value'] ?? null, $f['stat_three_label'] ?? null,
            'vandila_content:destination:' . $slug,
        ]);
        $summary['destination']++;
    }

    foreach ($records as $record) {
        if ($record['entity'] !== 'place') continue;
        $f = $record['fields'];
        $slug = contentSlug((string)$f['name']);
        $destinationId = inferDestinationId($pdo, (string)$f['name']);
        $image = entityImage('place', (string)$f['name']);
        $sql = "INSERT INTO places
            (name, type, place_label, destination_id, short_description, full_description, latitude, longitude,
             estimated_duration, highlight_label, main_image, gallery_images, activities, is_active, seed_key)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '[]', '[]', ?, ?)
            ON DUPLICATE KEY UPDATE name=VALUES(name), type=VALUES(type), place_label=VALUES(place_label),
             destination_id=VALUES(destination_id), short_description=VALUES(short_description),
             full_description=VALUES(full_description), latitude=VALUES(latitude), longitude=VALUES(longitude),
             estimated_duration=VALUES(estimated_duration), highlight_label=VALUES(highlight_label),
             main_image=VALUES(main_image), is_active=VALUES(is_active), seed_key=VALUES(seed_key)";
        $pdo->prepare($sql)->execute([
            $f['name'], $f['type'] ?? 'visit', $f['place_label'] ?? null, $destinationId,
            $f['short_description'] ?? '', $f['full_description'] ?: ($f['short_description'] ?? ''),
            $f['latitude'] ?? null, $f['longitude'] ?? null, $f['estimated_duration'] ?? null,
            $f['highlight_label'] ?? null, $image, (int)($f['is_active'] ?? 1),
            'vandila_content:place:' . $slug,
        ]);
        $summary['place']++;
    }

    foreach ($records as $record) {
        if ($record['entity'] !== 'story') continue;
        $f = $record['fields'];
        $slug = contentSlug((string)$f['topic']);
        $cover = entityImage('story', (string)$f['topic']);
        $quote = trim((string)($f['quote_text'] ?? ''));
        if (!empty($f['quote_author'])) $quote .= ' — ' . trim((string)$f['quote_author']);
        $sql = "INSERT INTO gallery_stories
            (slug, topic, subtitle, description, best_for, cover_image, banner_image, category, intro_title,
             intro_body, quote_text, quote_image, cta_label, cta_image, photo_count, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)
            ON DUPLICATE KEY UPDATE topic=VALUES(topic), subtitle=VALUES(subtitle), description=VALUES(description),
             best_for=VALUES(best_for), cover_image=VALUES(cover_image), banner_image=VALUES(banner_image),
             category=VALUES(category), intro_title=VALUES(intro_title), intro_body=VALUES(intro_body),
             quote_text=VALUES(quote_text), quote_image=VALUES(quote_image), cta_label=VALUES(cta_label),
             cta_image=VALUES(cta_image)";
        $maxOrder = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM gallery_stories')->fetchColumn();
        $pdo->prepare($sql)->execute([
            $slug, $f['topic'], $f['subtitle'], $f['description'], $f['best_for'], $cover, $cover,
            $f['category'] ?? null, $f['intro_title'] ?? null, $f['intro_body'] ?: $f['description'],
            $quote, $cover, 'Explore Related Tours', $cover, $maxOrder + 10,
        ]);
        $summary['story']++;
    }

    $airportStmt = $pdo->prepare('SELECT id FROM places WHERE name = ? LIMIT 1');
    $airportStmt->execute([$airportName]);
    $airportId = (int)$airportStmt->fetchColumn();
    if (!$airportId) throw new RuntimeException('Airport place is missing: ' . $airportName);

    foreach ($records as $record) {
        if ($record['entity'] !== 'tour') continue;
        $f = $record['fields'];
        $slug = contentSlug((string)$f['title']);
        $category = trim((string)$f['category']);
        $categoryStmt = $pdo->prepare('SELECT id FROM tour_categories WHERE LOWER(name) = LOWER(?) LIMIT 1');
        $categoryStmt->execute([$category]);
        $categoryId = (int)$categoryStmt->fetchColumn();
        if (!$categoryId) {
            $nextOrder = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM tour_categories')->fetchColumn();
            $pdo->prepare('INSERT INTO tour_categories (name, slug, icon_class, sort_order, is_active) VALUES (?, ?, ?, ?, 1)')
                ->execute([$category, contentSlug($category), categoryIcon($category), $nextOrder]);
            $categoryId = (int)$pdo->lastInsertId();
        }

        $itinerary = is_array($f['itinerary'] ?? null) ? $f['itinerary'] : [];
        foreach ($itinerary as $index => &$day) $day['day'] = $index + 1;
        unset($day);
        $overview = trim((string)($f['overview'] ?? ''));
        if ($overview === '') {
            $overview = rtrim(trim((string)($f['subtitle'] ?? '')), '.') . '. ' . trim((string)($itinerary[0]['description'] ?? ''));
        }
        $cover = entityImage('tour', (string)$f['title']);
        $startEnd = $airportName . ' / ' . $airportName;
        $sql = "INSERT INTO tours
            (slug, title, subtitle, location, price, currency, pricing_status, child_price, child_price_same_as_adult,
             group_size, start_end_location, transport, best_time_to_visit, duration, nights, overview, cover_image,
             gallery_images, highlights, itinerary, inclusions, exclusions, important_info, category, category_id,
             tour_type, badge_label, publication_status, seed_key, seeded_at, is_popular, is_best_seller,
             default_pickup_location, fixed_dates)
            VALUES (?, ?, ?, ?, ?, 'LKR', 'confirmed', ?, 0, ?, ?, ?, ?, ?, ?, ?, ?, '[]', ?, ?, ?, ?, '[]', ?, ?, ?, ?, 'published', ?, NOW(), ?, ?, ?, '[]')
            ON DUPLICATE KEY UPDATE title=VALUES(title), subtitle=VALUES(subtitle), location=VALUES(location),
             price=VALUES(price), child_price=VALUES(child_price), group_size=VALUES(group_size),
             start_end_location=VALUES(start_end_location), transport=VALUES(transport),
             best_time_to_visit=VALUES(best_time_to_visit), duration=VALUES(duration), nights=VALUES(nights),
             overview=VALUES(overview), cover_image=VALUES(cover_image), highlights=VALUES(highlights),
             itinerary=VALUES(itinerary), inclusions=VALUES(inclusions), exclusions=VALUES(exclusions),
             category=VALUES(category), category_id=VALUES(category_id), tour_type=VALUES(tour_type),
             badge_label=VALUES(badge_label), publication_status=VALUES(publication_status), seed_key=VALUES(seed_key),
             is_popular=VALUES(is_popular), is_best_seller=VALUES(is_best_seller),
             default_pickup_location=VALUES(default_pickup_location)";
        $pdo->prepare($sql)->execute([
            $slug, $f['title'], $f['subtitle'] ?? null, $f['location'] ?? null, $f['price'], $f['child_price'] ?? null,
            $f['group_size'] ?? null, $startEnd, $f['transport'] ?? null, $f['best_time_to_visit'] ?? null,
            $f['duration'], $f['nights'] ?? null, $overview, $cover, jsonList($f['highlights'] ?? []),
            json_encode($itinerary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            jsonList($f['inclusions'] ?? []), jsonList($f['exclusions'] ?? []), $category, $categoryId,
            $f['tour_type'] ?? null, $f['badge_label'] ?? null, 'vandila_content:tour:' . $slug,
            (int)($f['is_popular'] ?? 0), (int)($f['is_best_seller'] ?? 0), $airportName,
        ]);

        $tourStmt = $pdo->prepare('SELECT id FROM tours WHERE slug = ? LIMIT 1');
        $tourStmt->execute([$slug]);
        $tourId = (int)$tourStmt->fetchColumn();

        $pdo->prepare('DELETE FROM tour_destinations_link WHERE tour_id = ?')->execute([$tourId]);
        $destinationIds = [];
        foreach (explode(',', (string)($f['destination_names'] ?? '')) as $destinationName) {
            $destinationId = inferDestinationId($pdo, trim($destinationName));
            if ($destinationId && !in_array($destinationId, $destinationIds, true)) $destinationIds[] = $destinationId;
        }
        $linkStmt = $pdo->prepare('INSERT INTO tour_destinations_link (tour_id, destination_id, sort_order) VALUES (?, ?, ?)');
        foreach ($destinationIds as $index => $destinationId) $linkStmt->execute([$tourId, $destinationId, $index]);

        $pdo->prepare('DELETE FROM tour_hotel_options WHERE tour_id = ?')->execute([$tourId]);
        $pdo->prepare('DELETE FROM tour_places WHERE tour_id = ?')->execute([$tourId]);
        $route = is_array($f['route_places'] ?? null) ? $f['route_places'] : [];
        array_unshift($route, ['place_name' => $airportName, 'place_type' => 'other', 'nights' => 0, 'place_id' => $airportId]);
        $route[] = ['place_name' => $airportName, 'place_type' => 'other', 'nights' => 0, 'place_id' => $airportId];
        $placeLookup = $pdo->prepare('SELECT id, destination_id, latitude, longitude, short_description, full_description, estimated_duration, main_image, gallery_images, activities, is_active FROM places WHERE LOWER(name) = LOWER(?) LIMIT 1');
        $routeInsert = $pdo->prepare("INSERT INTO tour_places
            (tour_id, destination_id, place_id, place_name, place_type, short_description, full_description,
             latitude, longitude, day_number, nights, sort_order, estimated_duration, main_image, gallery_images, activities, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($route as $index => $stop) {
            $placeLookup->execute([$stop['place_name']]);
            $place = $placeLookup->fetch(PDO::FETCH_ASSOC) ?: [];
            $destinationId = !empty($place['destination_id']) ? (int)$place['destination_id'] : inferDestinationId($pdo, (string)$stop['place_name']);
            $placeId = $stop['place_id'] ?? ($place['id'] ?? null);
            $routeInsert->execute([
                $tourId, $destinationId, $placeId ?: null, $stop['place_name'], $stop['place_type'] ?? 'visit',
                $place['short_description'] ?? null, $place['full_description'] ?? null, $place['latitude'] ?? null,
                $place['longitude'] ?? null, max(1, min(count($itinerary), $index ?: 1)),
                max(0, (int)($stop['nights'] ?? 0)), $index, $place['estimated_duration'] ?? null,
                $place['main_image'] ?? null, $place['gallery_images'] ?? '[]', $place['activities'] ?? '[]',
                isset($place['is_active']) ? (int)$place['is_active'] : 1,
            ]);
        }
        $summary['tour']++;
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, 'Import failed: ' . $e->getMessage() . "\n");
    exit(1);
}

echo 'Imported ' . count($records) . ' records: ';
echo implode(', ', array_map(static function ($entity, $count) {
    $plural = $entity === 'story' ? 'stories' : $entity . 's';
    return $count . ' ' . ($count === 1 ? $entity : $plural);
}, array_keys($summary), $summary));
echo ".\n";
