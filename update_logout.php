<?php
$dashboardFiles = array_merge(
    glob(__DIR__ . '/views/admin/*.php'),
    glob(__DIR__ . '/views/client/*.php')
);

$logoutBtn = "\n                <a href=\"logout.php\" class=\"icon-btn\" title=\"Logout\" style=\"color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;\">
                    <i class=\"fas fa-sign-out-alt\"></i>
                </a>";

foreach ($dashboardFiles as $file) {
    $content = file_get_contents($file);
    // Find the closing </a> of the user-profile block
    // It's usually like: <i class="fas fa-chevron-down" ...></i>
    //                 </a>
    if (strpos($content, 'href="logout.php"') === false) {
        $content = preg_replace('/(<a href="profile\.php".*?<\/a>)/is', '$1' . $logoutBtn, $content);
        file_put_contents($file, $content);
        echo "Updated $file\n";
    }
}

// Update header.php manually
$headerFile = __DIR__ . '/views/partials/header.php';
$headerContent = file_get_contents($headerFile);
if (strpos($headerContent, 'href="logout.php"') === false) {
    $headerLogout = "\n                    <a href=\"logout.php\" title=\"Logout\" style=\"color: #ef4444; margin-left: 15px; text-decoration: none; display: flex; align-items: center;\">\n                        <i class=\"fas fa-sign-out-alt\" style=\"font-size: 1.2rem;\"></i>\n                    </a>";
    $headerContent = preg_replace('/(<a href="profile\.php" style="display: flex;.*?<\/a>)/is', '$1' . $headerLogout, $headerContent);
    file_put_contents($headerFile, $headerContent);
    echo "Updated $headerFile\n";
}

echo "Done.";
