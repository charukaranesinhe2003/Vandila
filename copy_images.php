<?php
$brainDir = 'C:\\Users\\charu\\.gemini\\antigravity-ide\\brain\\017ff577-b81e-48e0-b152-2008482caa64';
$targetDir = 'f:\\CHANDILA\\Jtours\\Jtours_Tourist_Project\\assets\\images';

$destDir = $targetDir . '\\destinations';
$toursDir = $targetDir . '\\tours';

if (!is_dir($destDir)) mkdir($destDir, 0777, true);
if (!is_dir($toursDir)) mkdir($toursDir, 0777, true);

$images = [
    'srilanka' => 'srilanka_tour_1782943247798.png',
    'india' => 'india_tour_1782943258288.png',
    'maldives' => 'maldives_tour_1782943269196.png',
    'singapore' => 'singapore_tour_1782943278190.png',
    'malaysia' => 'malaysia_tour_1782943292478.png',
    'nepal' => 'nepal_tour_1782943301582.png',
    'cricket' => 'cricket_tour_1782943311498.png'
];

foreach ($images as $name => $filename) {
    $source = $brainDir . '\\' . $filename;
    
    // Destinations (all except cricket)
    if ($name !== 'cricket') {
        copy($source, $destDir . '\\' . $name . '.jpg');
    }
    
    // Tours (all except malaysia)
    if ($name !== 'malaysia') {
        copy($source, $toursDir . '\\' . $name . '.jpg');
    }
}

echo "Images copied successfully.\n";
?>
