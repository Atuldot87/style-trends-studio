<?php
header('Content-Type: application/json; charset=UTF-8');
require_once '../includes/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request.']);
    exit;
}

$name    = sanitize($_POST['customer_name']  ?? '');
$phone   = sanitize($_POST['customer_phone'] ?? '');
$rating  = max(1, min(5, (int)($_POST['rating'] ?? 5)));
$text    = sanitize($_POST['review_text']    ?? '');
$service = sanitize($_POST['service_name']   ?? '');

if (!$name || !$text) {
    echo json_encode(['success'=>false,'message'=>'Name and review text are required.']);
    exit;
}
if (strlen($text) < 20) {
    echo json_encode(['success'=>false,'message'=>'Please write at least 20 characters for your review.']);
    exit;
}

$db = getDB();
$stmt = $db->prepare(
    "INSERT INTO reviews (customer_name,customer_phone,rating,review_text,service_name,approved) VALUES (?,?,?,?,?,0)"
);
$stmt->bind_param('ssiss', $name, $phone, $rating, $text, $service);

if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Thank you! Your review has been submitted and will appear after approval.']);
} else {
    echo json_encode(['success'=>false,'message'=>'Failed to submit review. Please try again.']);
}
$stmt->close();
