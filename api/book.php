<?php
header('Content-Type: application/json; charset=UTF-8');
require_once '../includes/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Method not allowed']);
    exit;
}

$name    = sanitize($_POST['customer_name']  ?? '');
$phone   = sanitize($_POST['customer_phone'] ?? '');
$email   = sanitize($_POST['customer_email'] ?? '');
$svcId   = (int)($_POST['service_id']        ?? 0);
$date    = sanitize($_POST['booking_date']   ?? '');
$slot    = sanitize($_POST['time_slot']      ?? '');
$notes   = sanitize($_POST['notes']          ?? '');
$payMode = sanitize($_POST['payment_mode']   ?? 'pay_on_arrival');

/* ── Validation ── */
if (!$name || !$phone || !$date || !$slot) {
    echo json_encode(['success'=>false,'message'=>'Please fill in all required fields.']);
    exit;
}
if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
    echo json_encode(['success'=>false,'message'=>'Please enter a valid 10-digit Indian mobile number.']);
    exit;
}
if ($date < date('Y-m-d')) {
    echo json_encode(['success'=>false,'message'=>'Please select a future date.']);
    exit;
}

$validModes = ['pay_on_arrival','cash','upi','card','online'];
if (!in_array($payMode, $validModes)) $payMode = 'pay_on_arrival';

$db = getDB();
if (!$db) {
    echo json_encode(['success'=>false,'message'=>'Server error. Please try again.']);
    exit;
}

/* ── Duplicate-slot check ── */
$chk = $db->prepare(
    "SELECT id FROM bookings WHERE booking_date=? AND time_slot=? AND status NOT IN ('cancelled') LIMIT 1"
);
$chk->bind_param('ss', $date, $slot);
$chk->execute();
if ($chk->get_result()->num_rows > 0) {
    echo json_encode(['success'=>false,'message'=>'This slot was just taken. Please select another time.']);
    exit;
}
$chk->close();

/* ── Resolve service name ── */
$svcName = '';
if ($svcId > 0) {
    $sr = $db->prepare("SELECT service_name FROM services WHERE id=? AND active=1");
    $sr->bind_param('i', $svcId);
    $sr->execute();
    $sr->bind_result($svcName);
    $sr->fetch();
    $sr->close();
}

$ref = generateBookingRef();

/* ── Insert booking ── */
$ins = $db->prepare(
    "INSERT INTO bookings
     (booking_ref,customer_name,customer_phone,customer_email,service_id,service_name,booking_date,time_slot,notes,payment_mode,status)
     VALUES (?,?,?,?,?,?,?,?,?,?,'confirmed')"
);
$ins->bind_param('ssssisssss',
    $ref, $name, $phone, $email,
    $svcId, $svcName, $date, $slot, $notes, $payMode
);

if (!$ins->execute()) {
    error_log('[STS] Booking insert failed: ' . $ins->error);
    echo json_encode(['success'=>false,'message'=>'Booking failed. Please try again.']);
    exit;
}
$ins->close();

/* ── Notifications ── */
$booking = [
    'booking_ref'    => $ref,
    'customer_name'  => $name,
    'customer_phone' => $phone,
    'customer_email' => $email,
    'service_name'   => $svcName,
    'booking_date'   => $date,
    'time_slot'      => $slot,
    'payment_mode'   => $payMode,
];
notifyBookingConfirmed($booking);

echo json_encode([
    'success'     => true,
    'booking_ref' => $ref,
    'name'        => $name,
    'date'        => date('D, d M Y', strtotime($date)),
    'slot'        => $slot,
    'service'     => $svcName ?: 'General Appointment',
    'message'     => 'Your appointment is confirmed! See you soon.',
]);
