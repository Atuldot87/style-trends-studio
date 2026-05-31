<?php
header('Content-Type: application/json; charset=UTF-8');
require_once '../includes/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request method.']);
    exit;
}

$ref    = strtoupper(sanitize($_POST['booking_ref']    ?? ''));
$phone  = sanitize($_POST['customer_phone'] ?? '');
$reason = sanitize($_POST['cancel_reason']  ?? '');

if (!$ref || !$phone) {
    echo json_encode(['success'=>false,'message'=>'Booking reference and mobile number are required.']);
    exit;
}

$db = getDB();
$stmt = $db->prepare(
    "SELECT id,customer_name,customer_email,booking_date,time_slot,status
     FROM bookings WHERE booking_ref=? AND customer_phone=? LIMIT 1"
);
$stmt->bind_param('ss', $ref, $phone);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    echo json_encode(['success'=>false,'message'=>'Booking not found. Please check your reference number and mobile.']);
    exit;
}
if ($row['status'] === 'cancelled') {
    echo json_encode(['success'=>false,'message'=>'This booking is already cancelled.']);
    exit;
}
if ($row['status'] === 'completed') {
    echo json_encode(['success'=>false,'message'=>'Completed bookings cannot be cancelled.']);
    exit;
}

$upd = $db->prepare("UPDATE bookings SET status='cancelled', cancel_reason=? WHERE id=?");
$upd->bind_param('si', $reason, $row['id']);
$upd->execute();
$upd->close();

$bookingData = array_merge($row, [
    'booking_ref'    => $ref,
    'customer_phone' => $phone,
    'service_name'   => '',
]);
notifyBookingCancelled($bookingData);

echo json_encode([
    'success' => true,
    'message' => "Booking $ref has been cancelled successfully. We hope to see you again soon! Call 9709864233 to rebook.",
]);
