<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit("CLI execution only.\n");
require_once __DIR__ . '/../config/db.php';

$root = dirname(__DIR__);
$errors = [];
$warnings = [];
$checks = [];

function checkResult(string $name, bool $passed, mixed $details = null): void
{
    global $checks, $errors;
    $checks[] = ['name'=>$name,'passed'=>$passed,'details'=>$details];
    if (!$passed) $errors[] = $name . ($details ? ': ' . (is_scalar($details) ? $details : json_encode($details)) : '');
}

function scalar(PDO $pdo, string $sql): int
{
    return (int)$pdo->query($sql)->fetchColumn();
}

$counts = [];
foreach (['source_documents','hotels','hotel_rooms','hotel_offers','hotel_offer_rates','hotel_offer_supplements','destinations','tours','tour_places','tour_hotel_options'] as $table) {
    $counts[$table] = scalar($pdo, "SELECT COUNT(*) FROM `{$table}`");
}
$counts['seeded_tours'] = scalar($pdo, "SELECT COUNT(*) FROM tours WHERE seed_key LIKE 'vandila-production-v1:%'");
$counts['seeded_destinations'] = scalar($pdo, "SELECT COUNT(*) FROM destinations WHERE seed_key LIKE 'vandila-production-v1:%'");

checkResult('All 13 PDFs recorded', $counts['source_documents'] === 13, $counts['source_documents']);
checkResult('All PDFs successfully processed', scalar($pdo, "SELECT COUNT(*) FROM source_documents WHERE processing_status <> 'Successfully processed'") === 0);
checkResult('All PDFs visually verified', scalar($pdo, "SELECT COUNT(*) FROM source_documents WHERE verification_status <> 'visually_verified'") === 0);
checkResult('No duplicate source hashes', scalar($pdo, 'SELECT COUNT(*) FROM (SELECT content_sha256 FROM source_documents GROUP BY content_sha256 HAVING COUNT(*)>1) d') === 0);
checkResult('No duplicate destination slugs', scalar($pdo, 'SELECT COUNT(*) FROM (SELECT slug FROM destinations WHERE slug IS NOT NULL GROUP BY slug HAVING COUNT(*)>1) d') === 0);
checkResult('No duplicate tour slugs', scalar($pdo, 'SELECT COUNT(*) FROM (SELECT slug FROM tours WHERE slug IS NOT NULL GROUP BY slug HAVING COUNT(*)>1) d') === 0);
checkResult('No duplicate offer keys', scalar($pdo, 'SELECT COUNT(*) FROM (SELECT offer_key FROM hotel_offers GROUP BY offer_key HAVING COUNT(*)>1) d') === 0);
checkResult('No duplicate rate keys', scalar($pdo, 'SELECT COUNT(*) FROM (SELECT rate_key FROM hotel_offer_rates GROUP BY rate_key HAVING COUNT(*)>1) d') === 0);
checkResult('Valid offer date ranges', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offers WHERE validity_start>validity_end') === 0);
checkResult('Valid rate date ranges', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offer_rates WHERE season_start>season_end') === 0);
checkResult('Valid positive hotel rates', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offer_rates WHERE amount<0 OR currency NOT IN (\'LKR\',\'USD\',\'EUR\',\'GBP\')') === 0);
checkResult('Every rate traces to source and page', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offer_rates r LEFT JOIN hotel_offers o ON o.id=r.hotel_offer_id LEFT JOIN source_documents d ON d.id=o.source_document_id WHERE d.id IS NULL OR r.source_page<1 OR r.source_page>d.page_count') === 0);
checkResult('No orphan rooms', scalar($pdo, 'SELECT COUNT(*) FROM hotel_rooms r LEFT JOIN hotels h ON h.id=r.hotel_id WHERE h.id IS NULL') === 0);
checkResult('No orphan offers', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offers o LEFT JOIN hotels h ON h.id=o.hotel_id LEFT JOIN source_documents d ON d.id=o.source_document_id WHERE h.id IS NULL OR d.id IS NULL') === 0);
checkResult('No orphan tour destination links', scalar($pdo, 'SELECT COUNT(*) FROM tour_destinations_link l LEFT JOIN tours t ON t.id=l.tour_id LEFT JOIN destinations d ON d.id=l.destination_id WHERE t.id IS NULL OR d.id IS NULL') === 0);
checkResult('No orphan tour places', scalar($pdo, 'SELECT COUNT(*) FROM tour_places p LEFT JOIN tours t ON t.id=p.tour_id WHERE t.id IS NULL') === 0);
checkResult('No orphan hotel assignments', scalar($pdo, 'SELECT COUNT(*) FROM tour_hotel_options x LEFT JOIN tours t ON t.id=x.tour_id LEFT JOIN hotels h ON h.id=x.hotel_id LEFT JOIN hotel_rooms r ON r.id=x.room_id WHERE t.id IS NULL OR h.id IS NULL OR r.id IS NULL') === 0);
checkResult('Seed includes at least 20 tours', $counts['seeded_tours'] >= 20, $counts['seeded_tours']);
checkResult('Seed includes at least 25 destinations total', scalar($pdo, "SELECT COUNT(*) FROM destinations WHERE slug IN ('colombo','negombo','galle','unawatuna','mirissa','weligama','bentota','hikkaduwa','wadduwa','kalutara','yala-national-park','tissamaharama','udawalawe-national-park','ella','haputale','nuwara-eliya','kandy','sigiriya','dambulla','habarana','polonnaruwa','anuradhapura','trincomalee','nilaveli','pasikudah','arugam-bay','jaffna','kalpitiya','wilpattu-national-park','sinharaja','kitulgala','ratnapura','horton-plains','matale','neboda')") >= 25);
checkResult('All seeded tours are quote-required', scalar($pdo, "SELECT COUNT(*) FROM tours WHERE seed_key LIKE 'vandila-production-v1:%' AND pricing_status<>'quote_required'") === 0);
checkResult('No unsupported public selling prices', scalar($pdo, "SELECT COUNT(*) FROM tours WHERE seed_key LIKE 'vandila-production-v1:%' AND (price<>0 OR child_price<>0)") === 0);
checkResult('No fake image paths in seeded tours', scalar($pdo, "SELECT COUNT(*) FROM tours WHERE seed_key LIKE 'vandila-production-v1:%' AND (cover_image IS NOT NULL AND cover_image<>'')") === 0);
checkResult('No generic room price misuse', scalar($pdo, "SELECT COUNT(*) FROM hotel_rooms WHERE seed_key LIKE 'vandila-production-v1:%' AND price_per_night IS NOT NULL") === 0);
checkResult('Hotel offers require manual contract activation', scalar($pdo, 'SELECT COUNT(*) FROM hotel_offers WHERE is_active=1') === 0);

$tourStmt = $pdo->query("SELECT id,slug,itinerary FROM tours WHERE seed_key LIKE 'vandila-production-v1:%'");
$itineraryDays = 0;
$hotelCoverageMissing = [];
$hotelDestinations = ['colombo','wadduwa','kalutara','neboda','sigiriya','dambulla','kandy','nuwara-eliya','nilaveli','pasikudah'];
foreach ($tourStmt as $tour) {
    $days = json_decode((string)$tour['itinerary'], true);
    if (!is_array($days) || !$days) { $errors[] = 'Missing itinerary: ' . $tour['slug']; continue; }
    $numbers = array_column($days, 'day');
    if ($numbers !== range(1, count($days))) $errors[] = 'Day ordering invalid: ' . $tour['slug'];
    foreach ($days as $day) {
        $itineraryDays++;
        foreach (['title','starting_location','ending_location','main_destination','description','activities','transportation_type','approximate_driving_distance_km','approximate_travel_time','check_in_out','important_notes','latitude','longitude'] as $field) {
            if (!array_key_exists($field, $day) || $day[$field] === '') $errors[] = "Missing {$field}: {$tour['slug']} day {$day['day']}";
        }
        if (!empty($day['overnight']) && in_array($day['destination_slug'] ?? '', $hotelDestinations, true)) {
            $stmt=$pdo->prepare('SELECT COUNT(*) FROM tour_hotel_options WHERE tour_id=? AND day_number=? AND is_active=1');
            $stmt->execute([$tour['id'],$day['day']]);
            if (!(int)$stmt->fetchColumn()) $hotelCoverageMissing[] = $tour['slug'] . ' day ' . $day['day'];
        }
    }
}
checkResult('All itinerary days complete and ordered', !array_filter($errors, fn($error)=>str_starts_with($error,'Missing ')||str_starts_with($error,'Day ordering')),$itineraryDays);
checkResult('Every supported overnight stop has hotel assignment', !$hotelCoverageMissing, $hotelCoverageMissing);

$replacementCount = 0;
foreach ($pdo->query("SELECT title,overview,itinerary FROM tours WHERE seed_key LIKE 'vandila-production-v1:%'") as $row) {
    foreach ($row as $value) if (str_contains((string)$value, "�")) $replacementCount++;
}
checkResult('No Unicode replacement characters in seeded tours', $replacementCount === 0, $replacementCount);

$summary = ['generated_at'=>date(DATE_ATOM),'passed'=>count($errors)===0,'counts'=>$counts,'itinerary_days'=>$itineraryDays,'checks'=>$checks,'errors'=>array_values(array_unique($errors)),'warnings'=>$warnings];
$reportDir=$root.'/reports/production_seed';if(!is_dir($reportDir))mkdir($reportDir,0775,true);
file_put_contents($reportDir.'/database_validation.json',json_encode($summary,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
$markdown="# Production Seed Database Validation\n\nStatus: **".($summary['passed']?'PASS':'FAIL')."**  \nGenerated: {$summary['generated_at']}\n\n";
foreach($checks as $check)$markdown.='- '.($check['passed']?'PASS':'FAIL').' — '.$check['name'].($check['details']!==null?' (`'.(is_scalar($check['details'])?$check['details']:json_encode($check['details'])).'`)':'')."\n";
if($summary['errors']){$markdown.="\n## Errors\n\n";foreach($summary['errors'] as $error)$markdown.="- {$error}\n";}
file_put_contents($reportDir.'/VALIDATION_REPORT.md',$markdown);
echo json_encode($summary,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL;
exit($summary['passed']?0:1);
