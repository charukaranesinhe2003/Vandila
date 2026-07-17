<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit("CLI execution only.\n");
$root = dirname(__DIR__);
$destinations = require $root . '/data/production_seed/destinations.php';
$tours = require $root . '/data/production_seed/tours.php';
$manifest = [];

foreach ($destinations as $destination) {
    $manifest[] = [
        'entity_type'=>'destination','entity_slug'=>$destination['slug'],'image_type'=>'hero',
        'recommended_subject'=>$destination['name'] . ' landscape showing its verified character without staged wildlife',
        'suggested_filename'=>'destination-' . $destination['slug'] . '-hero.webp',
        'alt_text'=>$destination['name'] . ', ' . $destination['province'] . ', Sri Lanka',
        'aspect_ratio'=>'16:9','required_resolution'=>'1920x1080 minimum',
        'source_requirement'=>'Original commission or reputable stock/library source with location verified',
        'usage_rights_requirement'=>'Commercial web use, derivative resizing and social sharing permitted; attribution recorded when required',
        'database_path'=>null,
    ];
    $manifest[] = [
        'entity_type'=>'destination','entity_slug'=>$destination['slug'],'image_type'=>'gallery',
        'recommended_subject'=>'A people-respectful detail of ' . strtolower($destination['best_for']),
        'suggested_filename'=>'destination-' . $destination['slug'] . '-detail-01.webp',
        'alt_text'=>'Travel experience in ' . $destination['name'] . ', Sri Lanka',
        'aspect_ratio'=>'4:3','required_resolution'=>'1600x1200 minimum',
        'source_requirement'=>'Location and subject must be accurately captioned',
        'usage_rights_requirement'=>'Commercial web license with model/property releases where applicable',
        'database_path'=>null,
    ];
}

foreach ($tours as $tour) {
    $manifest[] = [
        'entity_type'=>'tour','entity_slug'=>$tour['slug'],'image_type'=>'cover',
        'recommended_subject'=>$tour['highlights'][0] . ' with a natural Sri Lankan setting',
        'suggested_filename'=>'tour-' . $tour['slug'] . '-cover.webp',
        'alt_text'=>$tour['title'] . ' — Sri Lanka tour',
        'aspect_ratio'=>'16:10','required_resolution'=>'1920x1200 minimum',
        'source_requirement'=>'Verified Sri Lankan location on this exact route; no composite that implies guaranteed wildlife',
        'usage_rights_requirement'=>'Commercial web, advertising and social-sharing rights',
        'database_path'=>null,
    ];
    foreach (array_slice($tour['itinerary'], 0, 3) as $index=>$day) {
        $manifest[] = [
            'entity_type'=>'tour_day','entity_slug'=>$tour['slug'],'day_number'=>$day['day'],'image_type'=>'itinerary',
            'recommended_subject'=>$day['main_destination'] . ': ' . ($day['activities'][0] ?? 'responsible travel experience'),
            'suggested_filename'=>'tour-' . $tour['slug'] . '-day-' . str_pad((string)$day['day'],2,'0',STR_PAD_LEFT) . '-' . ($index+1) . '.webp',
            'alt_text'=>$day['main_destination'] . ' on the ' . $tour['title'],
            'aspect_ratio'=>'3:2','required_resolution'=>'1800x1200 minimum',
            'source_requirement'=>'Exact location verified; current access and photography rules respected',
            'usage_rights_requirement'=>'Commercial web use with identifiable-person releases where applicable',
            'database_path'=>null,
        ];
    }
}

$output=$root.'/reports/production_seed/IMAGE_MANIFEST.json';
file_put_contents($output,json_encode(['generated_at'=>date(DATE_ATOM),'images_mapped'=>count($manifest),'policy'=>'Manifest only; no fake database paths populated.','items'=>$manifest],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
echo $output . PHP_EOL;
