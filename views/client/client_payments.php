<?php
$clientName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Paid Tours - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .page-header-banner {
            background: linear-gradient(135deg, #0b2559 0%, #1e40af 100%);
            border-radius: 16px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(11, 37, 89, 0.3);
        }
        .page-header-banner::after {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            background: url('data:image/svg+xml;utf8,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.05)"/></svg>') repeat;
            opacity: 0.5;
            pointer-events: none;
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        .header-content h2 { margin: 0 0 10px 0; font-size: 1.8rem; }
        .header-content p { margin: 0; color: #bfdbfe; font-size: 1rem; }

        .paid-tour-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .paid-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .paid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        }

        .card-top {
            background: #f8fafc;
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .card-top h3 {
            margin: 0 0 8px 0;
            color: var(--primary-blue);
            font-size: 1.15rem;
            line-height: 1.4;
        }
        .ref-badge {
            background: #e2e8f0;
            color: #475569;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-family: monospace;
            font-weight: 600;
        }
        
        .success-icon {
            color: #10b981;
            font-size: 1.5rem;
            background: #d1fae5;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .card-body {
            padding: 20px;
            flex-grow: 1;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: center;
        }
        .detail-row i {
            width: 24px;
            color: #94a3b8;
            font-size: 0.95rem;
        }
        .detail-row span {
            color: #475569;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .card-footer {
            padding: 20px;
            background: white;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .price-display {
            font-size: 1.25rem;
            font-weight: 700;
            color: #059669;
        }
        
        .btn-view-modern {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-view-modern:hover {
            background: #1e40af;
            color: white;
        }

        .empty-state {
            background: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            border: 1px dashed #cbd5e1;
        }
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }
        .empty-state h3 {
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        .empty-state p {
            color: #64748b;
            margin-bottom: 25px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>
    <div class="main-area">
        <?php 
        $pageTitle = 'My Paid Tours';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>

        <main class="dashboard-content">
            
            <div class="page-header-banner">
                <div class="header-content">
                    <h2><i class="fas fa-check-circle" style="color: #4ade80; margin-right: 10px;"></i> Paid & Confirmed Tours</h2>
                    <p>All your successfully completed payments and upcoming confirmed journeys.</p>
                </div>
            </div>

            <?php if (empty($paidBookings)): ?>
                <div class="empty-state">
                    <i class="far fa-credit-card"></i>
                    <h3>No Completed Payments Yet</h3>
                    <p>You haven't completed payments for any tours. Once you checkout, your confirmed tours will appear here.</p>
                    <a href="tours.php" class="btn-green" style="text-decoration:none; padding: 12px 25px; border-radius: 8px; font-weight: 600;">Browse Tour Packages</a>
                </div>
            <?php else: ?>
                <div class="paid-tour-grid">
                    <?php foreach ($paidBookings as $bk): ?>
                        <div class="paid-card">
                            <div class="card-top">
                                <div>
                                    <h3><?php echo htmlspecialchars($bk['tour_name'] ?: 'Custom Tour'); ?></h3>
                                    <span class="ref-badge"><i class="fas fa-hashtag"></i> <?php echo htmlspecialchars($bk['booking_ref']); ?></span>
                                </div>
                                <div class="success-icon" title="Payment Paid">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="detail-row">
                                    <i class="far fa-calendar-alt"></i>
                                    <span><strong>Travel Date:</strong> <?php echo date('M d, Y', strtotime($bk['travel_date'])); ?></span>
                                </div>
                                <div class="detail-row">
                                    <i class="fas fa-users"></i>
                                    <span><strong>Guests:</strong> <?php echo $bk['total_guests']; ?> (<?php echo $bk['adults']; ?>A, <?php echo $bk['children']; ?>C)</span>
                                </div>
                                <div class="detail-row">
                                    <i class="far fa-clock"></i>
                                    <span><strong>Paid On:</strong> <?php echo date('M d, Y', strtotime($bk['updated_at'] ?: $bk['created_at'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <div class="price-display">
                                    <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; display: block; line-height: 1;">Total Paid</span>
                                    LKR <?php echo number_format($bk['total_price'], 2); ?>
                                </div>
                                <a href="client_booking_details.php?id=<?php echo $bk['id']; ?>" class="btn-view-modern">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

</body>
</html>
