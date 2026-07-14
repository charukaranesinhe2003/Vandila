<?php
$file = 'f:\CHANDILA\Vandila\Vandila_tours\dal\TourDAL.php';
$lines = file($file);

// Keep lines 0 to 550 (which corresponds to line 1 to 551 in text editors)
// Delete lines 551 to 601 (which is 552 to 602 in text editors)
// Keep lines 602 to end

$newLines = [];
foreach ($lines as $i => $line) {
    $lineNum = $i + 1;
    if ($lineNum >= 552 && $lineNum <= 602) {
        continue;
    }
    $newLines[] = $line;
}

file_put_contents($file, implode("", $newLines));
echo "Fixed!";
