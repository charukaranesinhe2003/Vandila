<?php
// views/admin/admin_ai_importer.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../services/AIContentImporter/EntitySchemaRegistry.php';
$schemas = EntitySchemaRegistry::getAllSchemas();

$title = "AI Content Importer - Vandila Admin";
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <link rel="stylesheet" href="assets/css/ai-importer.css">
</head>
<body>
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>AI Importer</span>
                </div>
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
            <div class="ai-importer-container">
                <div class="ai-header">
                    <h2><i class="fas fa-robot"></i> AI-Assisted Content Importer</h2>
                    <p>Easily generate content using Gemini or ChatGPT, then paste it here to safely import into Vandila.</p>
                </div>

                <!-- Step 1 & 2: Configuration -->
                <div class="ai-card" id="step-config">
                    <h3>Step 1: Select Content to Import</h3>
                    
                    <div class="form-group">
                        <label for="entity_type">Content Type</label>
                        <select id="entity_type" class="form-select">
                            <option value="">-- Select Content Type --</option>
                            <?php foreach ($schemas as $key => $schema): ?>
                                <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($schema['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="operation">Operation</label>
                        <select id="operation" class="form-select">
                            <option value="create">Create New Record</option>
                            <option value="update">Update Existing Record</option>
                        </select>
                    </div>

                    <div class="form-group" id="record_id_group" style="display: none;">
                        <label for="record_id">Record ID to Update</label>
                        <input type="number" id="record_id" class="form-control" placeholder="Enter Database ID">
                    </div>

                    <button type="button" class="btn btn-primary" id="btn_generate_template">Generate Prompt Template</button>
                </div>

                <!-- Step 3: Template & Instructions -->
                <div class="ai-card" id="step-template" style="display: none;">
                    <h3>Step 2: Copy Prompt to AI</h3>
                    <p>Copy the text below and paste it into your favorite LLM (e.g., Gemini). Ask it to fill out the details based on your requirements.</p>
                    
                    <div class="template-wrapper">
                        <textarea id="generated_template" class="form-control ai-code-box" readonly rows="12"></textarea>
                        <button type="button" class="btn btn-secondary mt-2" id="btn_copy_template">
                            <i class="fas fa-copy"></i> Copy to Clipboard
                        </button>
                    </div>
                </div>

                <!-- Step 4: Paste Response -->
                <div class="ai-card" id="step-paste" style="display: none;">
                    <h3>Step 3: Paste AI Response</h3>
                    <p>Paste the completed VANDILA_CONTENT block exactly as the AI provided it.</p>
                    
                    <div class="form-group">
                        <textarea id="ai_response" class="form-control ai-code-box" rows="15" placeholder="=== VANDILA_CONTENT_START ===\n..."></textarea>
                    </div>

                    <button type="button" class="btn btn-primary" id="btn_analyze_response">Analyze & Preview</button>
                </div>

                <!-- Redirect happens automatically, no Review step needed here anymore -->
            </div>
        </main>
    </div>
</div>

<script src="assets/js/ai-importer.js?v=<?= filemtime(__DIR__ . '/../../assets/js/ai-importer.js') ?>"></script>
</body>
</html>
