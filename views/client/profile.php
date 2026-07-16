<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../../config/db.php';
$clientName = $_SESSION['user_name'] ?? '';

// Fetch User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$profilePhoto = $user['profile_photo'] ?? '';
$avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($clientName) . '&background=0b2559&color=fff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .profile-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 15px auto;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .upload-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--primary-blue);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: background 0.2s;
        }
        .upload-btn:hover { background: #002868; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 8px; color: #475569; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 1rem; color: #1e293b; }
        .form-group input:focus { outline: none; border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(0, 59, 149, 0.1); }
        .btn-submit { width: 100%; background: var(--accent-green); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background: #558b0c; }
        #alert-box { display: none; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Sidebar -->
    <?php 
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN') {
        include __DIR__ . '/../partials/admin_sidebar.php';
    } else {
        include __DIR__ . '/../partials/client_sidebar.php';
    }
    ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN'): ?>
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home" style="margin-right: 5px;"></i> Admin Dashboard / <span>My Profile</span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="user-info" style="text-align: right;">
                        <span class="user-name"><?php echo htmlspecialchars($clientName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                    <div class="user-avatar">
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" id="topbar-avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        <?php else: ?>
        <?php 
        $pageTitle = 'My Profile';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>
        <?php endif; ?>
        
        <main class="dashboard-content">
            
            <div class="profile-card">
                <div id="alert-box"></div>
                
                <form id="profileForm" enctype="multipart/form-data">
                    <div class="profile-header">
                        <div class="profile-avatar-wrapper">
                            <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" id="preview-avatar" class="profile-avatar">
                            <label for="profile_photo" class="upload-btn">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg, image/png, image/gif" style="display: none;" onchange="previewImage(this)">
                        </div>
                        <h3 style="margin: 0; color: var(--primary-blue);"><?php echo htmlspecialchars($user['full_name'] ?? ''); ?></h3>
                        <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">
                            <?php echo (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN') ? 'Administrator' : 'Client Member'; ?>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" name="country" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Changes</button>
                </form>
            </div>
            
        </main>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-avatar').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const alertBox = document.getElementById('alert-box');
    
    fetch('views/client/api_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alertBox.style.display = 'block';
        if (data.success) {
            alertBox.className = 'alert-success';
            alertBox.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
            if(data.photo_url) {
                document.getElementById('topbar-avatar').src = data.photo_url;
                document.getElementById('preview-avatar').src = data.photo_url;
            }
        } else {
            alertBox.className = 'alert-error';
            alertBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.error;
        }
    })
    .catch(err => {
        alertBox.style.display = 'block';
        alertBox.className = 'alert-error';
        alertBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> A network error occurred.';
    });
});
</script>

</body>
</html>
