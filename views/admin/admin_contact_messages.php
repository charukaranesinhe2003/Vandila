<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$messageCount = count($messages ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .contact-admin-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 22px 0;
        }
        .contact-stat {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .contact-stat i {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #0b2559;
            background: #eaf2ff;
            font-size: 1.1rem;
        }
        .contact-stat span {
            display: block;
            color: var(--text-gray);
            font-size: 0.82rem;
            font-weight: 700;
        }
        .contact-stat strong {
            display: block;
            margin-top: 3px;
            color: var(--text-dark);
            font-size: 1.55rem;
            font-weight: 800;
        }
        .full-width-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            overflow: hidden;
        }
        .full-width-card .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
        }
        .card-title {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dark);
        }
        .contact-message {
            white-space: pre-wrap;
            background: #f8fafc;
            padding: 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            color: #334155;
            line-height: 1.55;
        }
        .subject-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 999px;
            background: #eef2ff;
            color: #273e88;
            font-size: 0.78rem;
            font-weight: 800;
        }
        .message-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .contact-link {
            color: #0b2559;
            font-weight: 700;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        @media (max-width: 900px) {
            .contact-admin-stats {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .dashboard-content {
                padding: 15px;
            }
            .table-responsive {
                overflow-x: hidden;
            }
            .mobile-card-table,
            .mobile-card-table thead,
            .mobile-card-table tbody,
            .mobile-card-table th,
            .mobile-card-table td,
            .mobile-card-table tr {
                display: block;
                box-sizing: border-box;
            }
            .mobile-card-table thead tr {
                display: none;
            }
            .mobile-card-table tr.message-row {
                margin-bottom: 8px;
                border: 1px solid var(--border-color);
                border-radius: 10px;
                background: white;
            }
            .mobile-card-table tr.message-row td {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                border: none;
                border-bottom: 1px solid #f1f5f9;
                padding: 12px 15px !important;
                text-align: right;
            }
            .mobile-card-table tr.message-row td::before {
                content: attr(data-label);
                flex: 0 0 auto;
                color: var(--text-gray);
                font-size: 0.82rem;
                font-weight: 700;
                text-align: left;
            }
            .mobile-card-table tr.message-row td:last-child {
                border-bottom: none;
            }
            .client-avatar {
                display: none;
            }
            .client-info {
                text-align: right;
            }
            .mobile-card-table tr.details-row {
                border: 1px solid var(--border-color);
                border-top: none;
                background: white;
                border-radius: 0 0 10px 10px;
                margin-top: -8px;
                margin-bottom: 15px;
            }
            .mobile-card-table tr.details-row td {
                padding: 0 15px 15px !important;
                border: none !important;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Contact Messages</span>
                </div>
            </div>

            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="messageSearch" placeholder="Search contact messages...">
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

        <main class="dashboard-content">
            <div class="content-wrapper">
                <div class="page-header">
                    <div class="page-title">
                        <h2>Contact Messages</h2>
                        <p>View enquiries submitted from the public contact page.</p>
                    </div>
                </div>

                <div class="contact-admin-stats">
                    <div class="contact-stat">
                        <i class="far fa-envelope"></i>
                        <div><span>Total Messages</span><strong><?php echo $messageCount; ?></strong></div>
                    </div>
                    <div class="contact-stat">
                        <i class="fas fa-calendar-day"></i>
                        <div><span>Latest Message</span><strong><?php echo !empty($messages) ? date('M d', strtotime($messages[0]['created_at'])) : '-'; ?></strong></div>
                    </div>
                    <div class="contact-stat">
                        <i class="fas fa-headset"></i>
                        <div><span>Source</span><strong>Contact</strong></div>
                    </div>
                </div>

                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-envelope"></i> Submitted Contact Forms</h3>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="mobile-card-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Date Submitted</th>
                                        <th>Contact Details</th>
                                        <th>Subject</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($messages)): ?>
                                        <?php foreach ($messages as $message): ?>
                                            <?php
                                            $id = (int)$message['id'];
                                            $subject = trim((string)($message['subject'] ?? 'General Inquiry'));
                                            if ($subject === '') {
                                                $subject = 'General Inquiry';
                                            }
                                            ?>
                                            <tr class="message-row">
                                                <td data-label="Date Submitted"><?php echo date('M d, Y h:i A', strtotime($message['created_at'])); ?></td>
                                                <td class="searchable" data-label="Contact Details">
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($message['name']); ?>&background=0b2559&color=fff" class="client-avatar" alt="">
                                                        <div class="client-info">
                                                            <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                                            <span><a class="contact-link" href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a></span>
                                                            <?php if (!empty($message['phone'])): ?>
                                                                <span><a class="contact-link" href="tel:<?php echo htmlspecialchars($message['phone']); ?>"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($message['phone']); ?></a></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="searchable" data-label="Subject">
                                                    <span class="subject-badge"><i class="far fa-comment-dots"></i><?php echo htmlspecialchars($subject); ?></span>
                                                </td>
                                                <td data-label="Actions">
                                                    <div class="message-actions">
                                                        <button class="btn-outline-sm toggle-details-btn" data-id="<?php echo $id; ?>"><i class="fas fa-eye"></i> View Message</button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr id="details-<?php echo $id; ?>" class="details-row" style="display: none;">
                                                <td colspan="4" style="padding: 0 20px 20px; border-bottom: 2px solid #e2e8f0;">
                                                    <div class="contact-message"><?php echo nl2br(htmlspecialchars($message['message'])); ?></div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="empty-row"><td colspan="4" style="text-align: center; padding: 34px; color: var(--text-gray);">No contact messages received yet.</td></tr>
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
    const searchInput = document.getElementById('messageSearch');
    const rows = document.querySelectorAll('.message-row');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();

        rows.forEach(function(row) {
            const searchables = Array.from(row.querySelectorAll('.searchable')).map(function(td) {
                return td.textContent.toLowerCase();
            });
            const searchMatch = searchables.some(function(text) {
                return text.includes(searchTerm);
            });
            row.style.display = searchMatch ? '' : 'none';

            if (!searchMatch) {
                const button = row.querySelector('.toggle-details-btn');
                if (button) {
                    const detailsRow = document.getElementById('details-' + button.getAttribute('data-id'));
                    if (detailsRow) {
                        detailsRow.style.display = 'none';
                    }
                }
            }
        });
    }

    searchInput.addEventListener('input', filterTable);

    document.querySelectorAll('.toggle-details-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const detailsRow = document.getElementById('details-' + this.getAttribute('data-id'));
            if (!detailsRow) {
                return;
            }

            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = '';
                this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Message';
            } else {
                detailsRow.style.display = 'none';
                this.innerHTML = '<i class="fas fa-eye"></i> View Message';
            }
        });
    });

    document.addEventListener('keydown', function(event) {
        if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });
});
</script>
</body>
</html>
