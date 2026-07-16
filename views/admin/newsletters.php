<?php
$current_page = 'admin_newsletter.php';
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscribers - Vandila Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../../assets/css/dashboard.css') ?>">
</head>
<body>
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <button class="mobile-menu-toggle d-lg-none" type="button" aria-label="Toggle menu" onclick="document.querySelector('.admin-sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>
            <div class="header-left"><h1>Newsletter Subscribers</h1></div>
        </header>

        <div class="dashboard-content">
            <div class="data-table-card">
                <div class="card-header d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Subscriber List <span class="badge bg-secondary"><?= count($subscribers) ?></span></h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Email Address</th>
                                <th>Date Subscribed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($subscribers)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No subscribers found yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($subscribers as $index => $sub): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><strong><?= $e($sub['email']) ?></strong></td>
                                        <td><?= date('M d, Y h:i A', strtotime($sub['subscribed_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
