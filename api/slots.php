<?php
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
require_once '../includes/db.php';
require_once '../includes/functions.php';

$date = trim($_GET['date'] ?? '');

if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid date']);
    exit;
}

if ($date < date('Y-m-d')) {
    echo json_encode([]); // past date → empty
    exit;
}

echo json_encode(getAvailableSlots($date));
