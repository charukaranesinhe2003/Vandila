<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/vandila/tour-details.php?id=8");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'action' => 'submit_review',
    'review_name' => 'Auto Tester',
    'review_rating' => 4,
    'review_comment' => 'This is a test from curl.'
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
curl_close($ch);
echo $response;
