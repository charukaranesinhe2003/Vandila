<?php
$current_page = 'admin_accounts.php';
$editing = is_array($editAccount ?? null);
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$value = static function (string $key, $default = '') use ($editing, $editAccount) { return $editing ? ($editAccount[$key] ?? $default) : $default; };
$activeCount = count(array_filter($accounts, static fn($account) => ($account['status'] ?? '') === 'ACTIVE'));
$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    return strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[count($parts) - 1] ?? '', 0, 1));
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Accounts - Vandila Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../../assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-accounts.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-accounts.css') ?>">
</head>
<body>
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="accounts-header">
            <div class="accounts-title"><button class="menu-toggle" type="button"><i class="fas fa-bars"></i></button><span class="title-icon"><i class="fas fa-user-shield"></i></span><div><span>ACCESS CONTROL</span><h1>Admin Accounts</h1><p>Create administrators and control account access.</p></div></div>
            <div class="signed-in"><i class="fas fa-shield-alt"></i><span>Signed in as<strong><?= $e($_SESSION['user_name'] ?? 'Administrator') ?></strong></span></div>
        </header>

        <main class="accounts-page">
            <?php if (!empty($_GET['success'])): ?><div class="account-notice success"><i class="fas fa-check-circle"></i><?= $e($_GET['success']) ?></div><?php endif; ?>
            <?php if (!empty($_GET['error'])): ?><div class="account-notice error"><i class="fas fa-exclamation-circle"></i><?= $e($_GET['error']) ?></div><?php endif; ?>

            <section class="account-stats"><div><i class="fas fa-users-cog"></i><span>Total administrators<strong><?= count($accounts) ?></strong></span></div><div><i class="fas fa-user-check"></i><span>Active accounts<strong><?= $activeCount ?></strong></span></div><div><i class="fas fa-lock"></i><span>Security rule<strong>8+ character passwords</strong></span></div></section>

            <div class="accounts-grid">
                <section class="account-panel account-editor">
                    <div class="panel-heading"><span><i class="fas <?= $editing ? 'fa-user-edit' : 'fa-user-plus' ?>"></i></span><div><h2><?= $editing ? 'Edit administrator' : 'Create administrator' ?></h2><p><?= $editing ? 'Update identity, access, or set a new password.' : 'Add a secure account for another team member.' ?></p></div></div>
                    <form method="post" autocomplete="off" class="account-form">
                        <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="account_action" value="<?= $editing ? 'update' : 'create' ?>">
                        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editAccount['id'] ?>"><?php endif; ?>
                        <label>Full name <em>Required</em><input name="full_name" value="<?= $e($value('full_name')) ?>" required maxlength="255" placeholder="Administrator name" autocomplete="off"></label>
                        <label>Email address <em>Required</em><input type="email" name="email" value="<?= $e($value('email')) ?>" required maxlength="255" placeholder="name@vandila.com" autocomplete="off"></label>
                        <div class="form-pair"><label>Phone number <span>Optional</span><input name="mobile" value="<?= $e($value('mobile')) ?>" maxlength="50" placeholder="+94 77 123 4567"></label><label>Country <span>Optional</span><input name="country" value="<?= $e($value('country', 'Sri Lanka')) ?>" maxlength="100"></label></div>
                        <label>Account status<select name="status" <?= $editing && (int)$editAccount['id'] === (int)$_SESSION['user_id'] ? 'data-self-status' : '' ?>><option value="ACTIVE" <?= $value('status', 'ACTIVE') === 'ACTIVE' ? 'selected' : '' ?>>Active — can sign in</option><option value="DISABLED" <?= $value('status') === 'DISABLED' ? 'selected' : '' ?> <?= $editing && (int)$editAccount['id'] === (int)$_SESSION['user_id'] ? 'disabled' : '' ?>>Disabled — access blocked</option></select></label>
                        <div class="password-section"><div><strong><?= $editing ? 'Change password' : 'Set password' ?></strong><small><?= $editing ? 'Leave both fields empty to keep the current password.' : 'Use at least 8 characters.' ?></small></div><label><?= $editing ? 'New password' : 'Password' ?> <?= $editing ? '<span>Optional</span>' : '<em>Required</em>' ?><span class="password-input"><input type="password" name="password" minlength="8" <?= $editing ? '' : 'required' ?> autocomplete="new-password"><button type="button" data-password-toggle aria-label="Show password"><i class="far fa-eye"></i></button></span></label><label>Confirm password<span class="password-input"><input type="password" name="confirm_password" minlength="8" <?= $editing ? '' : 'required' ?> autocomplete="new-password"><button type="button" data-password-toggle aria-label="Show password"><i class="far fa-eye"></i></button></span></label></div>
                        <div class="account-actions"><?php if ($editing): ?><a href="admin_accounts.php" class="btn btn-light">Cancel</a><?php endif; ?><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i><?= $editing ? 'Save Account' : 'Create Account' ?></button></div>
                    </form>
                </section>

                <section class="account-panel account-list-panel">
                    <div class="panel-heading"><span><i class="fas fa-users"></i></span><div><h2>Administrators</h2><p>Only active administrators can access the admin panel.</p></div></div>
                    <div class="admin-list">
                        <?php foreach ($accounts as $account): $isSelf = (int)$account['id'] === (int)$_SESSION['user_id']; ?>
                            <article class="admin-row<?= $account['status'] === 'DISABLED' ? ' disabled' : '' ?>">
                                <div class="admin-avatar"><?php if (!empty($account['profile_photo'])): ?><img src="<?= $e($account['profile_photo']) ?>" alt=""><?php else: ?><?= $e($initials($account['full_name'])) ?><?php endif; ?></div>
                                <div class="admin-identity"><div><strong><?= $e($account['full_name']) ?></strong><?php if ($isSelf): ?><span class="you">You</span><?php endif; ?><span class="account-status <?= strtolower($account['status']) ?>"><?= $e($account['status']) ?></span></div><a href="mailto:<?= $e($account['email']) ?>"><?= $e($account['email']) ?></a><small><i class="far fa-calendar-alt"></i> Added <?= $e(date('M j, Y', strtotime($account['created_at']))) ?><?= $account['mobile'] ? ' · ' . $e($account['mobile']) : '' ?></small></div>
                                <div class="admin-actions"><a href="admin_accounts.php?edit=<?= (int)$account['id'] ?>" title="Edit account"><i class="fas fa-pen"></i></a><form method="post" onsubmit="return confirm('Permanently delete this administrator account?');"><input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="account_action" value="delete"><input type="hidden" name="id" value="<?= (int)$account['id'] ?>"><button type="submit" title="<?= $isSelf ? 'You cannot delete your own account' : 'Delete account' ?>" <?= $isSelf ? 'disabled' : '' ?>><i class="fas fa-trash"></i></button></form></div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>
<script>
document.querySelectorAll('[data-password-toggle]').forEach(function (button) { button.addEventListener('click', function () { const input = button.parentElement.querySelector('input'); const reveal = input.type === 'password'; input.type = reveal ? 'text' : 'password'; button.innerHTML = '<i class="far ' + (reveal ? 'fa-eye-slash' : 'fa-eye') + '"></i>'; }); });
</script>
</body>
</html>
