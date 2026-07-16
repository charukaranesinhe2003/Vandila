<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$experience = $editingExperience ?? [
    'id' => '',
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'country' => '',
    'destination' => '',
    'trip_date' => '',
    'rating' => 5,
    'title' => '',
    'story' => '',
    'highlight' => '',
    'trip_type' => 'Solo Trip',
    'photo_path' => '',
    'status' => 'PENDING',
    'moderation_note' => '',
];
$isEdit = !empty($experience['id']);
$pendingCount = count(array_filter($experiences, fn($item) => ($item['status'] ?? '') === 'PENDING'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experiences - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .exp-admin-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 22px; }
        .exp-admin-head h2 { margin: 0 0 6px; color: var(--primary-blue); }
        .exp-admin-head p { margin: 0; color: var(--text-gray); }
        .setting-panel { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px 20px; display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 20px; }
        .setting-panel h3 { margin: 0 0 5px; color: var(--text-dark); }
        .setting-panel p { margin: 0; color: var(--text-gray); font-size: .9rem; }
        .toggle-form { display: flex; gap: 10px; align-items: center; }
        .toggle-pill { display: inline-flex; border: 1px solid var(--border-color); border-radius: 999px; overflow: hidden; background: #f8fafc; }
        .toggle-pill label { cursor: pointer; padding: 9px 14px; font-weight: 700; color: var(--text-gray); }
        .toggle-pill input { display: none; }
        .toggle-pill input:checked + span { color: #fff; background: var(--primary-blue); }
        .toggle-pill span { display: inline-block; padding: 9px 14px; border-radius: 999px; }
        .admin-alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; font-weight: 600; }
        .admin-alert.success { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .admin-alert.error { color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; }
        .exp-table-wrap { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
        .exp-table { width: 100%; border-collapse: collapse; }
        .exp-table th { background: #f8fafc; color: var(--text-gray); text-align: left; font-size: .78rem; text-transform: uppercase; padding: 14px 16px; border-bottom: 1px solid var(--border-color); }
        .exp-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .exp-table tr:last-child td { border-bottom: 0; }
        .exp-thumb { width: 70px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); background: #f8fafc; }
        .exp-title strong { display: block; color: var(--text-dark); margin-bottom: 4px; }
        .exp-title span { color: var(--text-gray); font-size: .82rem; }
        .badge-status { display: inline-flex; padding: 5px 9px; border-radius: 999px; font-weight: 800; font-size: .72rem; }
        .badge-status.APPROVED { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .badge-status.PENDING { color: #b45309; background: #fffbeb; border: 1px solid #fde68a; }
        .badge-status.FEATURED { color: #7c4a03; background: #fff1c7; border: 1px solid #e5b957; }
        .badge-status.REJECTED { color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; }
        .badge-status.ARCHIVED { color: #596273; background: #eef1f5; border: 1px solid #d7dce4; }
        .exp-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .icon-action { min-width: 36px; height: 36px; border: 1px solid var(--border-color); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #fff; color: var(--primary-blue); text-decoration: none; cursor: pointer; padding: 0 10px; font-weight: 700; }
        .icon-action.approve { color: #047857; }
        .icon-action.delete { color: #dc2626; }
        .exp-form-panel { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
        .exp-form-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 20px; }
        .exp-form-head h3 { margin: 0 0 6px; color: var(--text-dark); }
        .exp-form-head p { margin: 0; color: var(--text-gray); font-size: .9rem; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; margin-bottom: 6px; font-size: .85rem; font-weight: 600; color: var(--text-dark); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; border: 1px solid var(--border-color); border-radius: 8px; padding: 11px 12px; font-family: 'Inter', sans-serif; color: var(--text-dark); background: #fff; }
        .form-group textarea { min-height: 140px; resize: vertical; }
        .form-help { color: var(--text-gray); font-size: .75rem; margin-top: 5px; }
        .current-preview { display: flex; gap: 14px; align-items: center; padding: 12px; border: 1px dashed var(--border-color); border-radius: 8px; background: #f8fafc; }
        .current-preview img { width: 96px; height: 68px; object-fit: cover; border-radius: 6px; }
        .form-actions { display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 20px; }
        .btn-primary-admin, .btn-secondary-admin { border-radius: 8px; padding: 11px 16px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid transparent; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-primary-admin { background: var(--primary-blue); color: #fff; }
        .btn-secondary-admin { background: #fff; color: var(--text-dark); border-color: var(--border-color); }
        @media (max-width: 900px) {
            .exp-admin-head, .setting-panel, .exp-form-head { flex-direction: column; align-items: stretch; }
            .form-grid { grid-template-columns: 1fr; }
            .exp-table, .exp-table thead, .exp-table tbody, .exp-table tr, .exp-table th, .exp-table td { display: block; }
            .exp-table thead { display: none; }
            .exp-table tr { border-bottom: 1px solid var(--border-color); }
            .exp-table td { display: flex; justify-content: space-between; gap: 16px; text-align: right; }
            .exp-table td::before { content: attr(data-label); color: var(--text-gray); font-weight: 700; text-align: left; }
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
                <div class="breadcrumb"><i class="fas fa-home"></i> Admin Dashboard / <span>Experiences</span></div>
            </div>
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit;">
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
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content">
            <div class="exp-admin-head">
                <div>
                    <h2>Manage Experiences</h2>
                    <p>Review traveler submissions, edit details, approve pending stories, and control moderation.</p>
                </div>
                <a href="admin_experiences.php#experience-form" class="btn-primary-admin"><i class="fas fa-plus"></i> Add Experience</a>
            </div>

            <section class="setting-panel">
                <div>
                    <h3>Approval Process</h3>
                    <p>All public submissions wait for admin review before publishing. Pending: <?php echo (int)$pendingCount; ?></p>
                </div>
                <span class="badge-status APPROVED"><i class="fas fa-shield-alt"></i>&nbsp; Moderation required</span>
            </section>

            <?php if ($success): ?>
                <div class="admin-alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="admin-alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="exp-table-wrap">
                <table class="exp-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Experience</th>
                            <th>Traveler</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($experiences as $row): ?>
                            <tr>
                                <td data-label="Photo">
                                    <?php if (!empty($row['photo_path'])): ?>
                                        <img class="exp-thumb" src="<?php echo htmlspecialchars($row['photo_path']); ?>" alt="">
                                    <?php else: ?>
                                        <div class="exp-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--text-gray);"><i class="far fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Experience">
                                    <div class="exp-title">
                                        <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                                        <span><?php echo htmlspecialchars($row['destination']); ?> · <?php echo htmlspecialchars($row['trip_type']); ?></span>
                                    </div>
                                </td>
                                <td data-label="Traveler"><?php echo htmlspecialchars($row['full_name']); ?><br><span style="color:var(--text-gray);font-size:.8rem;"><?php echo htmlspecialchars($row['country']); ?></span></td>
                                <td data-label="Rating"><?php echo (int)$row['rating']; ?> / 5</td>
                                <td data-label="Status"><span class="badge-status <?php echo htmlspecialchars($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                <td data-label="Actions">
                                    <div class="exp-actions">
                                        <?php if (($row['status'] ?? '') === 'PENDING'): ?>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                                <button class="icon-action approve" type="submit" title="Approve"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form method="POST"><input type="hidden" name="action" value="reject"><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button class="icon-action delete" type="submit" title="Reject"><i class="fas fa-times"></i></button></form>
                                        <?php endif; ?>
                                        <?php if (in_array(($row['status'] ?? ''), ['APPROVED','FEATURED'], true)): ?><form method="POST"><input type="hidden" name="action" value="<?php echo ($row['status'] ?? '') === 'FEATURED' ? 'approve' : 'feature'; ?>"><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button class="icon-action" type="submit" title="<?php echo ($row['status'] ?? '') === 'FEATURED' ? 'Remove featured status' : 'Mark featured'; ?>"><i class="fas fa-star"></i></button></form><?php endif; ?>
                                        <?php if (($row['status'] ?? '') !== 'ARCHIVED'): ?><form method="POST"><input type="hidden" name="action" value="archive"><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>"><button class="icon-action" type="submit" title="Archive"><i class="fas fa-archive"></i></button></form><?php endif; ?>
                                        <a class="icon-action" href="admin_experiences.php?edit=<?php echo (int)$row['id']; ?>#experience-form" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form method="POST" onsubmit="return confirm('Delete this experience?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <button class="icon-action delete" type="submit" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($experiences)): ?>
                            <tr><td colspan="6" style="text-align:center;color:var(--text-gray);padding:28px;">No experiences found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <section class="exp-form-panel" id="experience-form">
                <div class="exp-form-head">
                    <div>
                        <h3><?php echo $isEdit ? 'Edit Experience' : 'Add Experience'; ?></h3>
                        <p>Edit every detail shown on the public Experiences page.</p>
                    </div>
                    <?php if ($isEdit): ?>
                        <a href="admin_experiences.php#experience-form" class="btn-secondary-admin"><i class="fas fa-plus"></i> New Experience</a>
                    <?php endif; ?>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$experience['id']); ?>">

                    <div class="form-grid">
                        <?php if (!empty($experience['photos'])): ?>
                            <div class="form-group full">
                                <label>Current Photos</label>
                                <div class="current-preview">
                                    <?php foreach ($experience['photos'] as $photo): ?>
                                        <img src="<?php echo htmlspecialchars($photo); ?>" alt="">
                                    <?php endforeach; ?>
                                    <div>
                                        <strong><?php echo htmlspecialchars($experience['title'] ?: 'Experience photos'); ?></strong>
                                        <div class="form-help"><?php echo count($experience['photos']); ?> photo(s)</div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input id="full_name" name="full_name" type="text" required value="<?php echo htmlspecialchars($experience['full_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input id="email" name="email" type="email" required value="<?php echo htmlspecialchars($experience['email']); ?>">
                        </div>
                        <div class="form-group"><label for="phone">Phone</label><input id="phone" name="phone" type="text" value="<?php echo htmlspecialchars((string)($experience['phone'] ?? '')); ?>"></div>
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <input id="country" name="country" type="text" required value="<?php echo htmlspecialchars($experience['country']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="destination">Destination *</label>
                            <input id="destination" name="destination" type="text" required value="<?php echo htmlspecialchars($experience['destination']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="trip_date">Trip Date</label>
                            <input id="trip_date" name="trip_date" type="date" value="<?php echo htmlspecialchars((string)$experience['trip_date']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="trip_type">Trip Type *</label>
                            <input id="trip_type" name="trip_type" type="text" required value="<?php echo htmlspecialchars($experience['trip_type']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating *</label>
                            <select id="rating" name="rating" required>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?php echo $i; ?>" <?php echo (int)$experience['rating'] === $i ? 'selected' : ''; ?>><?php echo $i; ?> / 5</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="PENDING" <?php echo ($experience['status'] ?? '') === 'PENDING' ? 'selected' : ''; ?>>Pending</option>
                                <option value="APPROVED" <?php echo ($experience['status'] ?? '') === 'APPROVED' ? 'selected' : ''; ?>>Approved</option>
                                <option value="FEATURED" <?php echo ($experience['status'] ?? '') === 'FEATURED' ? 'selected' : ''; ?>>Featured</option>
                                <option value="REJECTED" <?php echo ($experience['status'] ?? '') === 'REJECTED' ? 'selected' : ''; ?>>Rejected</option>
                                <option value="ARCHIVED" <?php echo ($experience['status'] ?? '') === 'ARCHIVED' ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label for="title">Experience Title *</label>
                            <input id="title" name="title" type="text" required value="<?php echo htmlspecialchars($experience['title']); ?>">
                        </div>
                        <div class="form-group full">
                            <label for="highlight">Short Highlight</label>
                            <input id="highlight" name="highlight" type="text" value="<?php echo htmlspecialchars((string)($experience['highlight'] ?? '')); ?>">
                        </div>
                        <div class="form-group full">
                            <label for="story">Story *</label>
                            <textarea id="story" name="story" required><?php echo htmlspecialchars($experience['story']); ?></textarea>
                        </div>
                        <div class="form-group full"><label for="moderation_note">Internal Moderation Note</label><textarea id="moderation_note" name="moderation_note"><?php echo htmlspecialchars((string)($experience['moderation_note'] ?? '')); ?></textarea><div class="form-help">Visible only to administrators.</div></div>
                        <div class="form-group">
                            <label for="photo_file">Upload Photos</label>
                            <input id="photo_file" name="photo_file[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                            <div class="form-help">Uploading replaces the saved photo gallery when saved.</div>
                        </div>
                        <div class="form-group">
                            <label for="photo_path">Photo Path</label>
                            <input id="photo_path" name="photo_path" type="text" value="<?php echo htmlspecialchars((string)$experience['photo_path']); ?>" placeholder="assets/uploads/experiences/photo.jpg">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="admin_experiences.php" class="btn-secondary-admin">Cancel</a>
                        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> <?php echo $isEdit ? 'Save Experience' : 'Add Experience'; ?></button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>
</body>
</html>
