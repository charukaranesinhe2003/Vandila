<?php
require_once __DIR__ . '/config/init.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'ADMIN') {
    header('Location: login.php');
    exit();
}

$hotelId = max(0, (int)($_GET['hotel_id'] ?? 0));
$status = $_GET['status'] ?? '';
$params = [];
$where = ['1=1'];
if ($hotelId) { $where[] = 'o.hotel_id = ?'; $params[] = $hotelId; }
if (in_array($status, ['pdf_verified','pending_review','conflict'], true)) { $where[] = 'o.verification_status = ?'; $params[] = $status; }
$sql = "SELECT o.*, h.name AS hotel_name, d.filename AS source_filename,
        (SELECT COUNT(*) FROM hotel_offer_rates r WHERE r.hotel_offer_id=o.id) AS rate_count,
        (SELECT COUNT(*) FROM hotel_offer_supplements s WHERE s.hotel_offer_id=o.id) AS supplement_count
        FROM hotel_offers o JOIN hotels h ON h.id=o.hotel_id JOIN source_documents d ON d.id=o.source_document_id
        WHERE " . implode(' AND ', $where) . ' ORDER BY h.name,o.validity_start';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
$hotels = $pdo->query('SELECT id,name FROM hotels WHERE is_active=1 ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$rateStmt = $pdo->prepare('SELECT r.*, hr.room_name FROM hotel_offer_rates r JOIN hotel_rooms hr ON hr.id=r.hotel_room_id WHERE r.hotel_offer_id=? ORDER BY r.season_start,hr.room_name,FIELD(r.occupancy_basis,\'single\',\'double\',\'triple\',\'quad\',\'per_room\',\'per_person\',\'other\')');

$pageTitle = 'Hotel Contract Offers';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>.dashboard-content{padding:24px}.offer-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px;margin-bottom:18px}.source-note{font-size:.84rem;color:#64748b;overflow-wrap:anywhere}.rate-table{font-size:.86rem}.badge-pdf_verified{background:#d1fae5;color:#065f46}.badge-pending_review{background:#fef3c7;color:#92400e}.badge-conflict{background:#fee2e2;color:#991b1b}@media(max-width:768px){.dashboard-content{padding:14px}.offer-card{padding:14px}.rate-scroll{overflow:auto}}</style>
</head>
<body><div class="dashboard-layout">
<?php include __DIR__ . '/views/partials/admin_sidebar.php'; ?>
<div class="main-area"><header class="topbar"><button class="menu-toggle"><i class="fas fa-bars"></i></button><strong><?= htmlspecialchars($pageTitle) ?></strong></header>
<main class="dashboard-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Hotel Contract Offers</h1><p class="text-muted mb-0">Confidential DMC rates with source document and page traceability.</p></div><a class="btn btn-outline-primary" href="admin_hotels.php"><i class="fas fa-bed"></i> Hotels</a></div>
    <form class="card card-body mb-4" method="get"><div class="row g-3"><div class="col-md-5"><label class="form-label">Hotel</label><select class="form-select" name="hotel_id"><option value="">All hotels</option><?php foreach($hotels as $hotel): ?><option value="<?= (int)$hotel['id'] ?>" <?= $hotelId===(int)$hotel['id']?'selected':'' ?>><?= htmlspecialchars($hotel['name']) ?></option><?php endforeach; ?></select></div><div class="col-md-4"><label class="form-label">Verification</label><select class="form-select" name="status"><option value="">All statuses</option><?php foreach(['pdf_verified'=>'PDF verified','pending_review'=>'Pending review','conflict'=>'Conflict'] as $value=>$label): ?><option value="<?= $value ?>" <?= $status===$value?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select></div><div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Filter</button></div></div></form>
    <?php foreach($offers as $offer): $rateStmt->execute([$offer['id']]); $rates=$rateStmt->fetchAll(PDO::FETCH_ASSOC); ?>
        <article class="offer-card">
            <div class="d-flex flex-wrap justify-content-between gap-3"><div><h2 class="h5 mb-1"><?= htmlspecialchars($offer['hotel_name']) ?> — <?= htmlspecialchars($offer['offer_name']) ?></h2><p class="mb-1"><?= htmlspecialchars($offer['validity_start']) ?> to <?= htmlspecialchars($offer['validity_end']) ?> · <?= htmlspecialchars($offer['currency']) ?> · <?= htmlspecialchars($offer['meal_basis']) ?></p><p class="source-note mb-0"><strong>Source:</strong> <?= htmlspecialchars($offer['source_filename']) ?> · <?= (int)$offer['rate_count'] ?> rate rows · <?= (int)$offer['supplement_count'] ?> supplements</p></div><span class="badge align-self-start badge-<?= htmlspecialchars($offer['verification_status']) ?>"><?= htmlspecialchars(str_replace('_',' ',$offer['verification_status'])) ?></span></div>
            <details class="mt-3"><summary class="btn btn-sm btn-outline-secondary">View rate traceability</summary><div class="rate-scroll mt-3"><table class="table table-sm rate-table"><thead><tr><th>Room</th><th>Season</th><th>Occupancy</th><th>Meal</th><th>Rate</th><th>Page</th><th>Status</th></tr></thead><tbody><?php foreach($rates as $rate): ?><tr><td><?= htmlspecialchars($rate['room_name']) ?></td><td><?= htmlspecialchars($rate['season_start']) ?> – <?= htmlspecialchars($rate['season_end']) ?></td><td><?= htmlspecialchars($rate['occupancy_basis']) ?></td><td><?= htmlspecialchars($rate['meal_plan']) ?></td><td><?= htmlspecialchars($rate['currency']) ?> <?= number_format((float)$rate['amount'],2) ?></td><td><?= (int)$rate['source_page'] ?></td><td><?= htmlspecialchars(str_replace('_',' ',$rate['verification_status'])) ?><?= !$rate['is_active']?' (inactive)':'' ?></td></tr><?php endforeach; ?></tbody></table></div></details>
        </article>
    <?php endforeach; ?>
    <?php if(!$offers): ?><div class="alert alert-info">No offers match the selected filters.</div><?php endif; ?>
</main></div></div></body></html>
