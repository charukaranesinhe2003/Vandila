<?php
// views/admin/admin_payments.php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo time(); ?>">
    <style>
        .full-width-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-top: 20px;
            overflow: hidden;
        }
        .full-width-card .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .summary-icon.green { background: #dcfce7; color: #16a34a; }
        .summary-icon.orange { background: #fef3c7; color: #d97706; }
        .summary-icon.blue { background: #dbeafe; color: #2563eb; }
        .summary-info h4 { margin: 0; color: var(--text-gray); font-size: 0.85rem; text-transform: uppercase; }
        .summary-info p { margin: 5px 0 0; font-size: 1.5rem; font-weight: 700; color: var(--text-dark); }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; }
            .summary-cards { grid-template-columns: repeat(2, 1fr); gap: 15px; }
            .summary-card { flex-direction: column; text-align: center; gap: 10px; padding: 15px; }
            
            .table-responsive { overflow-x: hidden; }
            .mobile-card-table, .mobile-card-table thead, .mobile-card-table tbody, .mobile-card-table th, .mobile-card-table td, .mobile-card-table tr { display: block; box-sizing: border-box; }
            .mobile-card-table { width: 100%; border: none; background: transparent; box-shadow: none; }
            .mobile-card-table thead tr { display: none; }
            .mobile-card-table tr.payment-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .mobile-card-table tr.payment-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            .mobile-card-table tr.payment-row td > * { max-width: 100%; word-break: break-word; }
            .mobile-card-table tr.payment-row td:last-child { border-bottom: none; }
            .mobile-card-table tr.payment-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .client-avatar { display: none; }
            .client-cell { justify-content: flex-end; text-align: right; }
            .client-info { text-align: right; }
            .mobile-card-table tr.empty-row td { display: block; text-align: center !important; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Admin Sidebar -->
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Payments</span>
                </div>
            </div>
            
            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="paymentSearch" placeholder="Search by Client or Booking Ref...">
                </div>
            </div>
            
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="user-avatar">
                        <?php 
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title">
                        <h2>Payment Overview</h2>
                        <p>Track all incoming payments, pending transactions, and revenue.</p>
                    </div>
                </div>
                <?php 
                    $totalRevenue = 0;
                    $pendingPayments = 0;
                    $paidCount = 0;
                    foreach ($bookings as $b) {
                        if ($b['payment_status'] === 'Paid') {
                            $totalRevenue += (float)($b['total_price'] ?? 0);
                            $paidCount++;
                        } else {
                            $pendingPayments++;
                        }
                    }
                ?>
                <div class="summary-cards">
                    <div class="summary-card">
                        <div class="summary-icon green"><i class="fas fa-hand-holding-usd"></i></div>
                        <div class="summary-info">
                            <h4>Total Revenue (Paid)</h4>
                            <p>LKR <?php echo number_format($totalRevenue, 2); ?></p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon orange"><i class="fas fa-hourglass-half"></i></div>
                        <div class="summary-info">
                            <h4>Pending Payments</h4>
                            <p><?php echo $pendingPayments; ?> Bookings</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon blue"><i class="fas fa-check-circle"></i></div>
                        <div class="summary-info">
                            <h4>Paid Bookings</h4>
                            <p><?php echo $paidCount; ?> Bookings</p>
                        </div>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-credit-card"></i> All Payments</h3>
                        <div>
                            <select id="paymentStatusFilter" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter';">
                                <option value="All">All Payments (Default)</option>
                                <option value="Paid">Paid</option>
                                <option value="Pending">Pending</option>
                                <option value="Partial">Partial</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="mobile-card-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Booking Ref</th>
                                        <th>Client</th>
                                        <th>Tour</th>
                                        <th>Amount Due</th>
                                        <th>Payment Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($bookings)): ?>
                                        <?php foreach ($bookings as $b): ?>
                                            <?php 
                                                $paymentBadge = 'orange'; // default
                                                if ($b['payment_status'] === 'Paid') $paymentBadge = 'green';
                                                if ($b['payment_status'] === 'Pending') $paymentBadge = 'red';
                                            ?>
                                            <tr class="payment-row" data-status="<?php echo htmlspecialchars($b['payment_status']); ?>">
                                                <td class="searchable" data-label="Booking Ref" style="font-family: monospace; color: var(--primary-blue);"><strong><?php echo htmlspecialchars($b['booking_ref']); ?></strong></td>
                                                <td class="searchable" data-label="Client">
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($b['full_name']); ?>&background=random" class="client-avatar">
                                                        <div class="client-info">
                                                            <strong><?php echo htmlspecialchars($b['full_name']); ?></strong>
                                                            <span><?php echo htmlspecialchars($b['email']); ?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="searchable" data-label="Tour"><?php echo htmlspecialchars($b['tour_name']); ?></td>
                                                <td data-label="Amount Due" style="font-weight: 600;">LKR <?php echo number_format($b['total_price'] ?? 0, 2); ?></td>
                                                <td data-label="Payment Status"><span class="badge <?php echo $paymentBadge; ?>"><?php echo htmlspecialchars($b['payment_status']); ?></span></td>
                                                <td data-label="Actions" style="display:flex; justify-content:flex-end;">
                                                    <a href="admin_booking_details.php?id=<?php echo $b['id']; ?>" class="btn-outline-sm" style="padding: 6px 12px; font-size: 0.8rem; text-decoration: none;"><i class="fas fa-eye"></i> View Details</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="empty-row"><td colspan="6" style="text-align: center; padding: 30px; color: var(--text-gray);">No payment records found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('paymentSearch');
    const statusFilter = document.getElementById('paymentStatusFilter');
    const rows = document.querySelectorAll('.payment-row');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value;
        
        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const searchables = Array.from(row.querySelectorAll('.searchable')).map(td => td.textContent.toLowerCase());
            
            let statusMatch = (selectedStatus === 'All') || (rowStatus === selectedStatus);
            let searchMatch = searchables.some(text => text.includes(searchTerm));
            
            if (statusMatch && searchMatch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    
    // Ctrl+K shortcut
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput.focus();
        }
    });
});
</script>
</body>
</html>
