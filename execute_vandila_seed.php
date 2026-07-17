<?php
$projectRoot = __DIR__;
$images = [
    'C:\Users\charu\.gemini\antigravity-ide\brain\bccc8043-cb19-4888-930b-8f3792b26b68\sigiriya_rock_1784209290814.png' => 'sigiriya_rock.png',
    'C:\Users\charu\.gemini\antigravity-ide\brain\bccc8043-cb19-4888-930b-8f3792b26b68\ella_bridge_1784209311656.png' => 'ella_bridge.png',
    'C:\Users\charu\.gemini\antigravity-ide\brain\bccc8043-cb19-4888-930b-8f3792b26b68\yala_leopard_1784209326035.png' => 'yala_leopard.png',
    'C:\Users\charu\.gemini\antigravity-ide\brain\bccc8043-cb19-4888-930b-8f3792b26b68\mirissa_beach_1784209339646.png' => 'mirissa_beach.png',
    'C:\Users\charu\.gemini\antigravity-ide\brain\bccc8043-cb19-4888-930b-8f3792b26b68\kandy_temple_1784209353162.png' => 'kandy_temple.png'
];

echo "<h3>Step 1: Copying Ultra-Realistic Generated Photos...</h3>";
$targetDir = $projectRoot . '/assets/images/tours';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

foreach ($images as $source => $filename) {
    $target = $targetDir . '/' . $filename;
    if (file_exists($source)) {
        if (@copy($source, $target)) {
            echo "Copied: $filename <br>";
        } else {
            echo "Failed to copy: $filename <br>";
        }
    } else {
        echo "Source not found: $source <br>";
    }
}

echo "<h3>Step 2: Applying New Ultra-Realistic Seed & PDFs to Vandila Database...</h3>";
$_SERVER['argv'] = ['seed_script', '--migrate', '--apply'];
try {
    require $projectRoot . '/database/seed_vandila_production.php';
    echo "<p style='color:green'>New seed successfully applied!</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Seed Error: " . $e->getMessage() . "</p>";
}

echo "<h2>All Done! Check your Vandila tours to see the new ultra-realistic photos and data.</h2>";
?>
