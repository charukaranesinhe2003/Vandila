<?php
require 'config/init.php';
require 'dal/FeedbackDAL.php';
global $pdo;

$dal = new FeedbackDAL($pdo);
$data = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '1234567890',
    'subject' => 'Support',
    'message' => 'Hello World'
];

$result = $dal->createFeedback($data);
if ($result) {
    echo "SUCCESS\n";
} else {
    echo "FAIL\n";
    print_r($pdo->errorInfo());
}
