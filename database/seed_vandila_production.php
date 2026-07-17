<?php
declare(strict_types=1);

/**
 * Idempotent production inventory import.
 *
 * Validate only: php database/seed_vandila_production.php --dry-run
 * First apply:   php database/seed_vandila_production.php --migrate --apply
 * Repeat apply:  php database/seed_vandila_production.php --apply
 * Cleanup:       php database/seed_vandila_production.php --rollback
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI execution only.\n");
}

require_once __DIR__ . '/../config/db.php';

const SEED_NAMESPACE = 'vandila-production-v1';
const BATCH_KEY = 'vandila-production-2026-07-16-v1';

$root = dirname(__DIR__);
$reportDir = $root . '/reports/production_seed';
if (!is_dir($reportDir) && !mkdir($reportDir, 0775, true) && !is_dir($reportDir)) {
    throw new RuntimeException('Unable to create report directory.');
}
$logFile = $reportDir . '/import.log';
$errorFile = $reportDir . '/import_errors.log';

function seedLog(string $message, array $context = [], bool $error = false): void
{
    global $logFile, $errorFile;
    $line = '[' . date('c') . '] ' . $message;
    if ($context) $line .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $line .= PHP_EOL;
    file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    if ($error) file_put_contents($errorFile, $line, FILE_APPEND | LOCK_EX);
    echo $line;
}

function jsonValue(mixed $value): string
{
    $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    return $json;
}

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $stmt->execute([$table]);
    return (bool)$stmt->fetchColumn();
}

function applyMigration(PDO $pdo, string $path): void
{
    if (tableExists($pdo, 'source_documents')) {
        seedLog('Schema support already present; migration skipped.');
        return;
    }
    $sql = file_get_contents($path);
    if ($sql === false) throw new RuntimeException('Cannot read migration: ' . $path);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    foreach (array_filter(array_map('trim', explode(';', (string)$sql))) as $statement) {
        $pdo->exec($statement);
    }
    seedLog('Applied additive production seed migration.');
}

function assertUnique(array $rows, string $key, string $label): void
{
    $values = array_column($rows, $key);
    if (count($values) !== count(array_unique($values))) {
        throw new RuntimeException("Duplicate {$label} detected.");
    }
}

function validateData(array $inventory, array $destinations, array $hotels, array $tours): array
{
    assertUnique($inventory, 'document_key', 'document key');
    assertUnique($inventory, 'sha256', 'PDF content hash');
    assertUnique($destinations, 'slug', 'destination slug');
    assertUnique($hotels, 'slug', 'hotel slug');
    assertUnique($tours, 'slug', 'tour slug');
    $documentKeys = array_flip(array_column($inventory, 'document_key'));
    $roomKeys = [];
    $offerKeys = [];
    $rateCount = 0;
    $supplementCount = 0;
    foreach ($hotels as $hotel) {
        foreach ($hotel['rooms'] as $room) {
            if (isset($roomKeys[$room['key']])) throw new RuntimeException('Duplicate room key: ' . $room['key']);
            $roomKeys[$room['key']] = true;
        }
        foreach ($hotel['offers'] as $offer) {
            if (!isset($documentKeys[$offer['pdf']])) throw new RuntimeException('Missing source PDF key: ' . $offer['pdf']);
            if (isset($offerKeys[$offer['key']])) throw new RuntimeException('Duplicate offer key: ' . $offer['key']);
            if ($offer['start'] > $offer['end']) throw new RuntimeException('Invalid offer range: ' . $offer['key']);
            $offerKeys[$offer['key']] = true;
            foreach ($offer['rates'] as $rateGroup) {
                if (!isset($roomKeys[$rateGroup['room']])) throw new RuntimeException('Unknown room key: ' . $rateGroup['room']);
                $matrices = $rateGroup['meal_matrices'] ?? $rateGroup['periods'];
                foreach ($matrices as $matrix) {
                    if ($matrix[0] > $matrix[1]) throw new RuntimeException('Invalid rate range in ' . $offer['key']);
                    $amounts = isset($rateGroup['meal_matrices']) ? $matrix[3] : $matrix[2];
                    foreach ($amounts as $amount) if (!is_numeric($amount) || $amount < 0) throw new RuntimeException('Invalid rate amount in ' . $offer['key']);
                    $rateCount += count($amounts);
                }
            }
            $supplementCount += count($offer['supplements']);
        }
    }
    $itineraryDays = 0;
    foreach ($tours as $tour) {
        if (!$tour['itinerary']) throw new RuntimeException('Tour has no itinerary: ' . $tour['slug']);
        $expected = range(1, count($tour['itinerary']));
        if (array_column($tour['itinerary'], 'day') !== $expected) throw new RuntimeException('Invalid day order: ' . $tour['slug']);
        foreach ($tour['route_slugs'] as $slug) {
            if (!in_array($slug, array_column($destinations, 'slug'), true)) throw new RuntimeException("Unknown destination {$slug} in {$tour['slug']}");
        }
        $itineraryDays += count($tour['itinerary']);
    }
    return ['pdfs'=>count($inventory),'destinations'=>count($destinations),'hotels'=>count($hotels),'rooms'=>count($roomKeys),'offers'=>count($offerKeys),'rates'=>$rateCount,'supplements'=>$supplementCount,'tours'=>count($tours),'itinerary_days'=>$itineraryDays];
}

function registerSeed(PDO $pdo, string $type, string $key, string $table, int $recordId, int $batchId): void
{
    $stmt = $pdo->prepare('INSERT INTO seeded_entities (seed_namespace,entity_type,entity_key,table_name,record_id,import_batch_id) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE table_name=VALUES(table_name),record_id=VALUES(record_id),import_batch_id=VALUES(import_batch_id),updated_at=CURRENT_TIMESTAMP');
    $stmt->execute([SEED_NAMESPACE, $type, $key, $table, $recordId, $batchId]);
}

function sourcePageText(string $documentKey, int $page): string
{
    $path = dirname(__DIR__) . '/data/pdf_extraction/text/' . $documentKey . '.txt';
    $text = is_file($path) ? (string)file_get_contents($path) : '';
    if ($text === '') return '';
    $pattern = '/===== PAGE ' . $page . ' =====\R(.*?)(?=\R===== PAGE |\z)/s';
    return preg_match($pattern, $text, $matches) ? trim($matches[1]) : '';
}

function rollbackSeed(PDO $pdo): void
{
    if (!tableExists($pdo, 'seeded_entities')) {
        throw new RuntimeException('Seed support schema is not installed; nothing can be safely rolled back.');
    }
    $pdo->beginTransaction();
    try {
        $tables = ['tour_hotel_options','tours','hotel_offer_supplements','hotel_offer_rates','hotel_offers','hotel_rooms','hotels','places','destinations','source_documents'];
        foreach ($tables as $table) {
            $stmt = $pdo->prepare('SELECT record_id FROM seeded_entities WHERE seed_namespace=? AND table_name=?');
            $stmt->execute([SEED_NAMESPACE, $table]);
            $ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
            if (!$ids) continue;
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $pdo->prepare("DELETE FROM `{$table}` WHERE id IN ({$placeholders})")->execute($ids);
            seedLog('Rollback removed seeded records.', ['table'=>$table,'count'=>count($ids)]);
        }
        $pdo->prepare('DELETE FROM seeded_entities WHERE seed_namespace=?')->execute([SEED_NAMESPACE]);
        $pdo->prepare("UPDATE seed_import_batches SET status='rolled_back',completed_at=NOW() WHERE batch_key=?")->execute([BATCH_KEY]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

$options = isset($_SERVER['argv']) ? array_slice($_SERVER['argv'], 1) : [];
$dryRun = in_array('--dry-run', $options, true);
$apply = in_array('--apply', $options, true);
$rollback = in_array('--rollback', $options, true);
$migrate = in_array('--migrate', $options, true);
if (($dryRun ? 1 : 0) + ($apply ? 1 : 0) + ($rollback ? 1 : 0) !== 1) {
    if (php_sapi_name() === 'cli') {
        exit("Choose exactly one action: --dry-run, --apply, or --rollback.\n");
    } else {
        echo "Choose exactly one action: --dry-run, --apply, or --rollback.<br>";
        return;
    }
}

try {
    $inventory = json_decode((string)file_get_contents($root . '/data/pdf_extraction/pdf_inventory.json'), true, 512, JSON_THROW_ON_ERROR);
    $destinations = require $root . '/data/production_seed/destinations.php';
    $hotels = require $root . '/data/production_seed/hotels_and_offers.php';
    $tours = require $root . '/data/production_seed/tours.php';
    $validation = validateData($inventory, $destinations, $hotels, $tours);
    seedLog('Structured seed validation passed.', $validation);
    if ($dryRun) return;
    if ($rollback) {
        rollbackSeed($pdo);
        seedLog('Safe rollback completed.');
        return;
    }
    if ($migrate) applyMigration($pdo, __DIR__ . '/migrations/2026_07_16_production_tour_seed_support.sql');
    if (!tableExists($pdo, 'source_documents')) throw new RuntimeException('Run first apply with --migrate.');

    $stats = ['inserted'=>0,'updated'=>0,'skipped'=>0,'failed'=>0,'destinations_created'=>0,'hotels_created'=>0,'rooms_created'=>0,'rooms_updated'=>0,'offers_created'=>0,'offers_updated'=>0,'rates_created'=>0,'rates_updated'=>0,'supplements_created'=>0,'supplements_updated'=>0,'tours_created'=>0,'tours_updated'=>0,'itinerary_days_created'=>0,'hotel_assignments_created'=>0];
    $pdo->beginTransaction();
    $batchStmt = $pdo->prepare("INSERT INTO seed_import_batches (batch_key,started_at,status,source_directory) VALUES (?,NOW(),'running','tours') ON DUPLICATE KEY UPDATE started_at=NOW(),completed_at=NULL,status='running',error_message=NULL");
    $batchStmt->execute([BATCH_KEY]);
    $batchId = (int)$pdo->query('SELECT id FROM seed_import_batches WHERE batch_key=' . $pdo->quote(BATCH_KEY))->fetchColumn();

    $documentMeta = [
        'pdf_01'=>['date'=>null,'start'=>'2026-05-01','end'=>'2026-10-31','hotel'=>'Water Garden Sigiriya','location'=>'Sigiriya','offer'=>'Summer 2026','notes'=>'Visually verified. Rate-table year labels conflict with contract validity; affected rows retained inactive for review.'],
        'pdf_02'=>['date'=>null,'start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'Water Garden Sigiriya','location'=>'Sigiriya','offer'=>'Winter 2026/27','notes'=>'Visually verified on all eight pages.'],
        'pdf_03'=>['date'=>null,'start'=>'2026-05-01','end'=>'2027-04-30','hotel'=>'Glenross Living','location'=>'Neboda','offer'=>'2026/27 Contract','notes'=>'Visually verified on all eight pages.'],
        'pdf_04'=>['date'=>null,'start'=>'2027-05-01','end'=>'2028-04-30','hotel'=>'Glenross Living','location'=>'Neboda','offer'=>'2027/28 Contract','notes'=>'Visually verified on all eight pages.'],
        'pdf_05'=>['date'=>'2026-02-16','start'=>'2026-11-01','end'=>'2027-10-31','hotel'=>'The Grand Hotel Nuwara Eliya','location'=>'Nuwara Eliya','offer'=>'Winter 2026/27 & Summer 2027','notes'=>'Scanned two-page letter; manually transcribed after visual verification.'],
        'pdf_06'=>['date'=>'2026-05-19','start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'Nilaveli Beach Hotel','location'=>'Nilaveli','offer'=>'Winter 2026/27','notes'=>'Scanned three-page letter; manually transcribed after visual verification.'],
        'pdf_07'=>['date'=>null,'start'=>'2026-05-01','end'=>'2026-10-31','hotel'=>'The Blue Water Hotel & Spa','location'=>'Wadduwa','offer'=>'Summer 2026','notes'=>'Visually verified on all eight pages.'],
        'pdf_08'=>['date'=>'2026-07-10','start'=>'2026-05-01','end'=>'2026-10-31','hotel'=>'Amaya Lake, Amaya Hills, Amaya Beach','location'=>'Dambulla, Kandy, Pasikudah','offer'=>'Summer 2026','notes'=>'Visually verified on all three pages.'],
        'pdf_09'=>['date'=>'2026-07-10','start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'Amaya Lake, Amaya Hills, Amaya Beach','location'=>'Dambulla, Kandy, Pasikudah','offer'=>'Winter 2026/27','notes'=>'Subject line says Winter 2025/26 but issue date, validity and tables say 2026/27; imported pending review.'],
        'pdf_10'=>['date'=>'2026-03-17','start'=>'2026-11-01','end'=>'2027-10-31','hotel'=>'Fairview Hotel Colombo','location'=>'Colombo','offer'=>'Winter 2026/27 & Summer 2027','notes'=>'Single page visually verified.'],
        'pdf_11'=>['date'=>'2026-03-16','start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'Royal Palms Beach Hotel','location'=>'Kalutara','offer'=>'Winter 2026/27','notes'=>'Single page visually verified.'],
        'pdf_12'=>['date'=>'2026-03-16','start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'Tangerine Beach Hotel','location'=>'Kalutara','offer'=>'Winter 2026/27','notes'=>'Single page visually verified.'],
        'pdf_13'=>['date'=>null,'start'=>'2026-11-01','end'=>'2027-04-30','hotel'=>'The Blue Water Hotel & Spa','location'=>'Wadduwa','offer'=>'Winter 2026/27','notes'=>'Visually verified on all nine pages.'],
    ];
    $documentIds = [];
    $sourceSql = 'INSERT INTO source_documents (document_key,filename,relative_path,file_size_bytes,page_count,content_sha256,normalized_text_sha256,document_date,validity_start,validity_end,extraction_method,processing_status,verification_status,extraction_notes,imported_at,import_batch_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,\'Successfully processed\',\'visually_verified\',?,NOW(),?) ON DUPLICATE KEY UPDATE filename=VALUES(filename),relative_path=VALUES(relative_path),file_size_bytes=VALUES(file_size_bytes),page_count=VALUES(page_count),normalized_text_sha256=VALUES(normalized_text_sha256),document_date=VALUES(document_date),validity_start=VALUES(validity_start),validity_end=VALUES(validity_end),extraction_method=VALUES(extraction_method),processing_status=VALUES(processing_status),verification_status=VALUES(verification_status),extraction_notes=VALUES(extraction_notes),imported_at=NOW(),import_batch_id=VALUES(import_batch_id)';
    $sourceStmt = $pdo->prepare($sourceSql);
    foreach ($inventory as $document) {
        $meta = $documentMeta[$document['document_key']];
        $method = in_array($document['document_key'], ['pdf_05','pdf_06'], true) ? 'visual transcription from rendered pages; text-layer cross-check' : 'pdfplumber text/table extraction plus full-page visual verification';
        $notes = $meta['notes'] . ' Hotel: ' . $meta['hotel'] . '; location: ' . $meta['location'] . '; offer: ' . $meta['offer'] . '.';
        $sourceStmt->execute([$document['document_key'],$document['filename'],$document['relative_path'],$document['file_size_bytes'],$document['page_count'],$document['sha256'],$document['normalized_text_sha256'],$meta['date'],$meta['start'],$meta['end'],$method,$notes,$batchId]);
        $idStmt = $pdo->prepare('SELECT id FROM source_documents WHERE document_key=?'); $idStmt->execute([$document['document_key']]); $id=(int)$idStmt->fetchColumn();
        $documentIds[$document['document_key']]=$id; registerSeed($pdo,'source_document',$document['document_key'],'source_documents',$id,$batchId);
    }

    $destinationIds = [];
    $placeIds = [];
    foreach ($destinations as $row) {
        $seedKey = SEED_NAMESPACE . ':destination:' . $row['slug'];
        $stmt=$pdo->prepare('SELECT id,seed_key FROM destinations WHERE slug=? OR seed_key=? ORDER BY seed_key IS NOT NULL DESC LIMIT 1'); $stmt->execute([$row['slug'],$seedKey]); $existing=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            $id=(int)$existing['id']; $stats['skipped']++; seedLog('Preserved existing destination.', ['slug'=>$row['slug'],'id'=>$id]);
        } else {
            $stmt=$pdo->prepare("INSERT INTO destinations (slug,name,header_text,description,region,district,province,latitude,longitude,category,best_for,best_season,traveler_types,accessibility_notes,environmental_notes,seo_title,seo_description,seo_keywords,verification_status,source_url,seed_key,sort_order,is_featured,booking_count,selected_tours) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0,0,0,'[]')");
            $stmt->execute([$row['slug'],$row['name'],$row['name'].' — Sri Lanka',$row['description'],$row['region'],$row['district'],$row['province'],$row['lat'],$row['lon'],$row['category'],$row['best_for'],$row['season'],$row['travelers'],$row['accessibility'],$row['environment'],$row['name'].' Travel Guide | Vandila Tours',substr($row['description'],0,300),'Sri Lanka travel, '.$row['name'].', '.$row['category'],'internet_verified',$row['source'],$seedKey]);
            $id=(int)$pdo->lastInsertId(); $stats['inserted']++; $stats['destinations_created']++; registerSeed($pdo,'destination',$row['slug'],'destinations',$id,$batchId);
        }
        $destinationIds[$row['slug']]=$id;
        $placeKey=SEED_NAMESPACE . ':place:' . $row['slug'];
        $stmt=$pdo->prepare('INSERT INTO places (name,type,place_label,destination_id,short_description,full_description,latitude,longitude,estimated_duration,highlight_label,gallery_images,activities,is_active,seed_key) VALUES (?,?,?,?,?,?,?,?,?,?,\'[]\',\'[]\',1,?) ON DUPLICATE KEY UPDATE destination_id=VALUES(destination_id),short_description=VALUES(short_description),full_description=VALUES(full_description),latitude=VALUES(latitude),longitude=VALUES(longitude),estimated_duration=VALUES(estimated_duration),highlight_label=VALUES(highlight_label),is_active=1');
        $type = str_contains(strtolower($row['category']), 'beach') ? 'beach' : (str_contains(strtolower($row['category']), 'wildlife') ? 'wildlife' : 'visit');
        $stmt->execute([$row['name'],$type,$row['category'],$id,substr($row['description'],0,240),$row['description'],$row['lat'],$row['lon'],'2–4 hours',$row['best_for'],$placeKey]);
        $idStmt=$pdo->prepare('SELECT id FROM places WHERE seed_key=?');$idStmt->execute([$placeKey]);$placeId=(int)$idStmt->fetchColumn();$placeIds[$row['slug']]=$placeId;registerSeed($pdo,'place',$row['slug'],'places',$placeId,$batchId);
    }

    $hotelIds=[];$roomIds=[];$hotelByDestination=[];
    foreach ($hotels as $hotel) {
        $seedKey=SEED_NAMESPACE . ':hotel:' . $hotel['slug'];
        $stmt=$pdo->prepare('SELECT id,seed_key FROM hotels WHERE slug=? OR seed_key=? ORDER BY seed_key IS NOT NULL DESC LIMIT 1');$stmt->execute([$hotel['slug'],$seedKey]);$existing=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing && empty($existing['seed_key'])) throw new RuntimeException('Manual hotel slug conflict: '.$hotel['slug']);
        $values=[$hotel['name'],$hotel['slug'],$hotel['type'],$hotel['tier'],$hotel['location'],$hotel['location'],$hotel['city'],$hotel['district'],$hotel['province'],'Sri Lanka',$hotel['check_in']??null,$hotel['check_out']??null,$hotel['meal_plan']??null,$hotel['lat'],$hotel['lon'],substr($hotel['description'],0,240),$hotel['description'],$hotel['website']??null,jsonValue($hotel['amenities']),jsonValue([]),jsonValue([]),1,'published','pdf_and_internet_verified',$seedKey];
        if ($existing) {
            $id=(int)$existing['id'];
            $sql='UPDATE hotels SET name=?,slug=?,type=?,tier=?,location_name=?,address=?,city=?,district=?,province=?,country=?,check_in_time=?,check_out_time=?,meal_plan=?,latitude=?,longitude=?,short_description=?,full_description=?,website_url=?,amenities=?,gallery_images=?,gallery_alt_json=?,is_active=?,publication_status=?,verification_status=?,seed_key=? WHERE id=?';
            $pdo->prepare($sql)->execute([...$values,$id]);$stats['updated']++;
        } else {
            $sql='INSERT INTO hotels (name,slug,type,tier,location_name,address,city,district,province,country,check_in_time,check_out_time,meal_plan,latitude,longitude,short_description,full_description,website_url,amenities,gallery_images,gallery_alt_json,is_active,publication_status,verification_status,seed_key) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
            $pdo->prepare($sql)->execute($values);$id=(int)$pdo->lastInsertId();$stats['inserted']++;$stats['hotels_created']++;
        }
        $hotelIds[$hotel['slug']]=$id;registerSeed($pdo,'hotel',$hotel['slug'],'hotels',$id,$batchId);
        foreach ($hotel['rooms'] as $order=>$room) {
            $roomSeed=SEED_NAMESPACE . ':room:' . $room['key'];
            $existsStmt=$pdo->prepare('SELECT COUNT(*) FROM hotel_rooms WHERE seed_key=?');$existsStmt->execute([$roomSeed]);$roomExisted=(bool)$existsStmt->fetchColumn();
            $sql='INSERT INTO hotel_rooms (hotel_id,room_name,room_type,tier,capacity_adults,capacity_children,max_occupancy,bed_count,bed_types,rooms_available,price_per_night,currency,gallery_images,amenities,is_active,sort_order,source_status,seed_key) VALUES (?,?,?,?,?,?,?,?,?,?,NULL,\'USD\',\'[]\',\'[]\',1,?,?,?) ON DUPLICATE KEY UPDATE hotel_id=VALUES(hotel_id),room_name=VALUES(room_name),room_type=VALUES(room_type),capacity_adults=VALUES(capacity_adults),capacity_children=VALUES(capacity_children),max_occupancy=VALUES(max_occupancy),bed_types=VALUES(bed_types),rooms_available=NULL,price_per_night=NULL,is_active=1,sort_order=VALUES(sort_order),source_status=VALUES(source_status)';
            $pdo->prepare($sql)->execute([$id,$room['name'],$room['type'],$hotel['tier'],$room['adults'],$room['children'],$room['max'],$room['bed_count']??1,$room['beds']??null,null,$order,$room['source'],$roomSeed]);
            $idStmt=$pdo->prepare('SELECT id FROM hotel_rooms WHERE seed_key=?');$idStmt->execute([$roomSeed]);$roomId=(int)$idStmt->fetchColumn();$roomIds[$room['key']]=$roomId;registerSeed($pdo,'room',$room['key'],'hotel_rooms',$roomId,$batchId);
            $stats[$roomExisted ? 'rooms_updated' : 'rooms_created']++;
        }
    }

    $offerIds=[];
    foreach ($hotels as $hotel) foreach ($hotel['offers'] as $offer) {
        $existsStmt=$pdo->prepare('SELECT COUNT(*) FROM hotel_offers WHERE offer_key=?');$existsStmt->execute([$offer['key']]);$offerExisted=(bool)$existsStmt->fetchColumn();
        $rawHeader=$offer['name'].' | '.$offer['start'].' to '.$offer['end'].' | '.$offer['meal'].' | '.$offer['market'];
        $sql='INSERT INTO hotel_offers (offer_key,hotel_id,source_document_id,offer_name,market,validity_start,validity_end,currency,meal_basis,tax_status,commission_status,payment_conditions,cancellation_policy,child_policy,restrictions_text,original_rate_wording,verification_status,is_active) VALUES (?,?,?,?,?,?,?,\'USD\',?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE hotel_id=VALUES(hotel_id),source_document_id=VALUES(source_document_id),offer_name=VALUES(offer_name),market=VALUES(market),validity_start=VALUES(validity_start),validity_end=VALUES(validity_end),meal_basis=VALUES(meal_basis),tax_status=VALUES(tax_status),commission_status=VALUES(commission_status),payment_conditions=VALUES(payment_conditions),cancellation_policy=VALUES(cancellation_policy),child_policy=VALUES(child_policy),restrictions_text=VALUES(restrictions_text),original_rate_wording=VALUES(original_rate_wording),verification_status=VALUES(verification_status),is_active=VALUES(is_active)';
        $pdo->prepare($sql)->execute([$offer['key'],$hotelIds[$hotel['slug']],$documentIds[$offer['pdf']],$offer['name'],$offer['market'],$offer['start'],$offer['end'],$offer['meal'],$offer['tax'],$offer['commission'],$offer['payment'],$offer['cancellation'],$offer['child'],$offer['restrictions'],$rawHeader,$offer['status'],(int)($offer['active'] ?? 0)]);
        $idStmt=$pdo->prepare('SELECT id FROM hotel_offers WHERE offer_key=?');$idStmt->execute([$offer['key']]);$offerId=(int)$idStmt->fetchColumn();$offerIds[$offer['key']]=$offerId;registerSeed($pdo,'hotel_offer',$offer['key'],'hotel_offers',$offerId,$batchId);$stats[$offerExisted ? 'offers_updated' : 'offers_created']++;
        foreach ($offer['rates'] as $group) {
            $occupancies=$group['occupancies']??['single','double','triple'];
            if (isset($group['meal_matrices'])) {
                $matrices=[];foreach($group['meal_matrices'] as $m)$matrices[]=[$m[0],$m[1],$m[3],$m[2],'pdf_verified',1];
            } else {
                $matrices=[];foreach($group['periods'] as $m)$matrices[]=[$m[0],$m[1],$m[2],$offer['meal'],$m[3]??'pdf_verified',$m[4]??1];
            }
            foreach ($matrices as $matrix) foreach ($matrix[2] as $position=>$amount) {
                $occupancy=$occupancies[$position];$rateKey=$offer['key'].'-'.$group['room'].'-'.$matrix[0].'-'.strtolower(str_replace(' ','-',$matrix[3])).'-'.$occupancy;
                $existsStmt=$pdo->prepare('SELECT COUNT(*) FROM hotel_offer_rates WHERE rate_key=?');$existsStmt->execute([$rateKey]);$rateExisted=(bool)$existsStmt->fetchColumn();
                $raw=sprintf('%s | %s to %s | %s %s | USD %.2f',$group['room'],$matrix[0],$matrix[1],$matrix[3],$occupancy,$amount);
                $sql='INSERT INTO hotel_offer_rates (rate_key,hotel_offer_id,hotel_room_id,source_page,season_start,season_end,occupancy_basis,meal_plan,amount,currency,rate_basis,taxes_included,raw_source_text,verification_status,is_active) VALUES (?,?,?,?,?,?,?,?,?,\'USD\',\'per room per night\',1,?,?,?) ON DUPLICATE KEY UPDATE hotel_offer_id=VALUES(hotel_offer_id),hotel_room_id=VALUES(hotel_room_id),source_page=VALUES(source_page),season_start=VALUES(season_start),season_end=VALUES(season_end),occupancy_basis=VALUES(occupancy_basis),meal_plan=VALUES(meal_plan),amount=VALUES(amount),currency=VALUES(currency),rate_basis=VALUES(rate_basis),taxes_included=VALUES(taxes_included),raw_source_text=VALUES(raw_source_text),verification_status=VALUES(verification_status),is_active=VALUES(is_active)';
                $pdo->prepare($sql)->execute([$rateKey,$offerId,$roomIds[$group['room']],$group['page'],$matrix[0],$matrix[1],$occupancy,$matrix[3],$amount,$raw,$matrix[4],$matrix[5]]);
                $idStmt=$pdo->prepare('SELECT id FROM hotel_offer_rates WHERE rate_key=?');$idStmt->execute([$rateKey]);$rateId=(int)$idStmt->fetchColumn();registerSeed($pdo,'hotel_offer_rate',$rateKey,'hotel_offer_rates',$rateId,$batchId);$stats[$rateExisted ? 'rates_updated' : 'rates_created']++;
            }
        }
        foreach ($offer['supplements'] as $index=>$supplement) {
            $suppKey=$offer['key'].'-'.($index+1).'-'.strtolower(preg_replace('/[^a-z0-9]+/i','-',$supplement['name']));
            $existsStmt=$pdo->prepare('SELECT COUNT(*) FROM hotel_offer_supplements WHERE supplement_key=?');$existsStmt->execute([$suppKey]);$supplementExisted=(bool)$existsStmt->fetchColumn();
            $raw=$supplement['raw']??($supplement['name'].' | '.($supplement['amount']??'conditional').' | '.($supplement['basis']??''));
            $sql='INSERT INTO hotel_offer_supplements (supplement_key,hotel_offer_id,source_page,name,amount,currency,charge_basis,applicable_start,applicable_end,child_rule,raw_source_text,verification_status,is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,\'pdf_verified\',1) ON DUPLICATE KEY UPDATE hotel_offer_id=VALUES(hotel_offer_id),source_page=VALUES(source_page),name=VALUES(name),amount=VALUES(amount),currency=VALUES(currency),charge_basis=VALUES(charge_basis),applicable_start=VALUES(applicable_start),applicable_end=VALUES(applicable_end),child_rule=VALUES(child_rule),raw_source_text=VALUES(raw_source_text),verification_status=VALUES(verification_status),is_active=1';
            $pdo->prepare($sql)->execute([$suppKey,$offerId,$supplement['page'],$supplement['name'],$supplement['amount']??null,$supplement['currency']??null,$supplement['basis']??null,$supplement['start']??null,$supplement['end']??null,$supplement['child']??null,$raw]);
            $idStmt=$pdo->prepare('SELECT id FROM hotel_offer_supplements WHERE supplement_key=?');$idStmt->execute([$suppKey]);$suppId=(int)$idStmt->fetchColumn();registerSeed($pdo,'hotel_offer_supplement',$suppKey,'hotel_offer_supplements',$suppId,$batchId);$stats[$supplementExisted ? 'supplements_updated' : 'supplements_created']++;
        }
    }

    $categoryRows=$pdo->query('SELECT name,id FROM tour_categories WHERE is_active=1')->fetchAll(PDO::FETCH_KEY_PAIR);
    $hotelMap=[
        'colombo'=>['fairview-hotel-colombo','fairview-standard'],'wadduwa'=>['the-blue-water-hotel-spa','blue-water-deluxe'],'kalutara'=>['tangerine-beach-hotel','tangerine-standard'],'neboda'=>['glenross-living','glenross-admiral-manor-suite'],'sigiriya'=>['water-garden-sigiriya','water-garden-deluxe-villa'],'dambulla'=>['amaya-lake-dambulla','amaya-lake-standard-villa'],'kandy'=>['amaya-hills-kandy','amaya-hills-deluxe'],'nuwara-eliya'=>['grand-hotel-nuwara-eliya','grand-deluxe-room'],'nilaveli'=>['nilaveli-beach-hotel','nilaveli-standard'],'pasikudah'=>['amaya-beach-pasikudah','amaya-beach-standard'],
    ];
    foreach ($tours as $tour) {
        $seedKey=SEED_NAMESPACE.':tour:'.$tour['slug'];
        $categoryId=(int)($categoryRows[$tour['category']]??0);
        if (!$categoryId) throw new RuntimeException('Unsupported tour category: '.$tour['category']);
        $itinerary=$tour['itinerary'];
        foreach ($itinerary as &$day) if (isset($hotelMap[$day['destination_slug']]) && $day['overnight']) {
            [$hotelSlug,$roomKey]=$hotelMap[$day['destination_slug']];
            foreach ($hotels as $hotel) if ($hotel['slug']===$hotelSlug) {$day['hotel']=$hotel['name'];break;}
            foreach ($hotels as $hotel) foreach($hotel['rooms'] as $room) if($room['key']===$roomKey){$day['room_category']=$room['name'];break 2;}
        }
        unset($day);
        $featurePoints=['Private flexible-date route','Request-based transparent pricing','Verified Sri Lankan destinations','Hotel contracts matched after date confirmation'];
        $legal=$tour['legal'];
        $values=[$tour['slug'],$tour['title'],$tour['subtitle'],$tour['location'],$tour['price'],$tour['currency'],$tour['pricing_status'],$tour['child_price'],$tour['child_same'],null,$tour['group_size'],$tour['start_end'],$tour['transport'],$tour['best'],$tour['duration'],$tour['nights'],$tour['overview'],$tour['cover_image'] ?? null,$tour['gallery_images'] ?? '[]',jsonValue($tour['highlights']),jsonValue($itinerary),jsonValue($tour['inclusions']),jsonValue($tour['exclusions']),jsonValue($tour['important']),jsonValue($featurePoints),'[]',jsonValue($legal),$tour['category'],$categoryId,$tour['tour_type'],$tour['badge']??null,$tour['publication_status'],$tour['seo_title'],$tour['seo_description'],$tour['seo_keywords'],!empty($tour['popular'])?1:0,!empty($tour['featured'])?1:0,$tour['pickup'],'[]',$seedKey];
        $existingStmt=$pdo->prepare('SELECT id FROM tours WHERE seed_key=?');$existingStmt->execute([$seedKey]);$tourId=(int)$existingStmt->fetchColumn();
        if ($tourId) {
            $sql='UPDATE tours SET slug=?,title=?,subtitle=?,location=?,price=?,currency=?,pricing_status=?,child_price=?,child_price_same_as_adult=?,special_offer=?,group_size=?,start_end_location=?,transport=?,best_time_to_visit=?,duration=?,nights=?,overview=?,cover_image=?,gallery_images=?,highlights=?,itinerary=?,inclusions=?,exclusions=?,important_info=?,feature_points=?,reviews_json=?,legal_notes=?,category=?,category_id=?,tour_type=?,badge_label=?,publication_status=?,seo_title=?,seo_description=?,seo_keywords=?,is_popular=?,is_best_seller=?,default_pickup_location=?,fixed_dates=?,seeded_at=NOW() WHERE seed_key=?';
            $pdo->prepare($sql)->execute($values);$stats['updated']++;$stats['tours_updated']++;
            $pdo->prepare('DELETE FROM tour_hotel_options WHERE tour_id=?')->execute([$tourId]);$pdo->prepare('DELETE FROM tour_places WHERE tour_id=?')->execute([$tourId]);$pdo->prepare('DELETE FROM tour_destinations_link WHERE tour_id=?')->execute([$tourId]);
        } else {
            $sql='INSERT INTO tours (slug,title,subtitle,location,price,currency,pricing_status,child_price,child_price_same_as_adult,special_offer,group_size,start_end_location,transport,best_time_to_visit,duration,nights,overview,cover_image,gallery_images,highlights,itinerary,inclusions,exclusions,important_info,feature_points,reviews_json,legal_notes,category,category_id,tour_type,badge_label,publication_status,seo_title,seo_description,seo_keywords,is_popular,is_best_seller,default_pickup_location,fixed_dates,seed_key,seeded_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())';
            $pdo->prepare($sql)->execute($values);$tourId=(int)$pdo->lastInsertId();$stats['inserted']++;$stats['tours_created']++;
        }
        registerSeed($pdo,'tour',$tour['slug'],'tours',$tourId,$batchId);
        $linked=[];
        foreach ($tour['route_slugs'] as $order=>$slug) if (!isset($linked[$slug])) {
            $pdo->prepare('INSERT INTO tour_destinations_link (tour_id,destination_id,sort_order) VALUES (?,?,?)')->execute([$tourId,$destinationIds[$slug],$order]);$linked[$slug]=true;
        }
        foreach ($itinerary as $day) {
            $slug=$day['destination_slug'];
            $type=str_contains(strtolower($destinations[array_search($slug,array_column($destinations,'slug'),true)]['category']??''),'beach')?'beach':'visit';
            $stmt=$pdo->prepare('INSERT INTO tour_places (tour_id,destination_id,place_id,place_name,place_type,short_description,full_description,latitude,longitude,day_number,sort_order,estimated_duration,gallery_images,activities,is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,\'[]\',?,1)');
            $stmt->execute([$tourId,$destinationIds[$slug],$placeIds[$slug],$day['main_destination'],$type,substr($day['description'],0,240),$day['description'],$day['latitude'],$day['longitude'],$day['day'],10,$day['approximate_travel_time'],jsonValue($day['activities'])]);
            $stats['itinerary_days_created']++;
            if (isset($hotelMap[$slug]) && $day['overnight']) {
                [$hotelSlug,$roomKey]=$hotelMap[$slug];
                $hotelPlaceStmt=$pdo->prepare("INSERT INTO tour_places (tour_id,destination_id,place_name,place_type,short_description,full_description,latitude,longitude,day_number,sort_order,estimated_duration,gallery_images,activities,is_active) SELECT ?,?,CONCAT('Overnight: ',name),'hotel',short_description,full_description,latitude,longitude,?,99,'Overnight','[]','[]',1 FROM hotels WHERE id=?");
                $hotelPlaceStmt->execute([$tourId,$destinationIds[$slug],$day['day'],$hotelIds[$hotelSlug]]);$tourPlaceId=(int)$pdo->lastInsertId();
                $optionKey=SEED_NAMESPACE.':hotel-option:'.$tour['slug'].':'.$day['day'].':'.$hotelSlug;
                $optionSql='INSERT INTO tour_hotel_options (tour_id,tour_place_id,destination_id,hotel_id,room_id,day_number,nights,meal_plan,option_label,tier,sort_order,is_default,is_active,seed_key) VALUES (?,?,?,?,?,?,1,?, ?,\'gold\',0,1,1,?)';
                $pdo->prepare($optionSql)->execute([$tourId,$tourPlaceId,$destinationIds[$slug],$hotelIds[$hotelSlug],$roomIds[$roomKey],$day['day'],'Contract meal plan selected after date confirmation','Date-matched contracted hotel option',$optionKey]);
                $optionId=(int)$pdo->lastInsertId();registerSeed($pdo,'tour_hotel_option',$optionKey,'tour_hotel_options',$optionId,$batchId);$stats['hotel_assignments_created']++;
            }
        }
    }
    $summary=jsonValue($stats);
    $pdo->prepare("UPDATE seed_import_batches SET completed_at=NOW(),status='completed',summary_json=? WHERE id=?")->execute([$summary,$batchId]);
    $pdo->commit();
    file_put_contents($reportDir.'/last_seed_summary.json',json_encode($stats,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));
    seedLog('Production seed completed.', $stats);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
    seedLog('Production seed failed.', ['error'=>$e->getMessage(),'file'=>$e->getFile(),'line'=>$e->getLine()], true);
    throw $e;
}
