<?php
/**
 * Style Trends Studio – Core Functions
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/email.php';

/* ── Helpers ──────────────────────────────────────────────── */
function generateBookingRef(): string {
    return 'STS' . date('ymd') . strtoupper(substr(uniqid('',true), -5));
}

function generateBillNo(): string {
    return 'BILL' . date('Ymd') . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);
}

function sanitize(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatPrice(float $min, ?float $max = null): string {
    if ($max && $max != $min) {
        return '₹' . number_format($min,0) . ' – ₹' . number_format($max,0);
    }
    return '₹' . number_format($min,0);
}

/* ── Auth ─────────────────────────────────────────────────── */
function isAdminLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function requireAdmin(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isAdminLoggedIn()) {
        header('Location: ' . (strpos($_SERVER['PHP_SELF'],'/admin/') !== false
            ? 'login.php'
            : 'admin/login.php'));
        exit;
    }
}

/* ── Services ─────────────────────────────────────────────── */
function getServices(): array {
    $db = getDB();
    if (!$db) return [];
    $r = $db->query("SELECT * FROM services WHERE active=1 ORDER BY category, sort_order, service_name");
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

/* ── Time Slots ───────────────────────────────────────────── */
function getAvailableSlots(string $date): array {
    $db = getDB();
    if (!$db) return [];

    $slots = [
        '09:00 AM','09:30 AM','10:00 AM','10:30 AM',
        '11:00 AM','11:30 AM','12:00 PM','12:30 PM',
        '01:00 PM','01:30 PM','02:00 PM','02:30 PM',
        '03:00 PM','03:30 PM','04:00 PM','04:30 PM',
        '05:00 PM','05:30 PM','06:00 PM','06:30 PM',
        '07:00 PM','07:30 PM','08:00 PM',
    ];

    // Sunday shorter hours
    if (date('N', strtotime($date)) == 7) {
        $slots = array_slice($slots, 2, 18); // 10AM–7PM
    }

    $stmt = $db->prepare(
        "SELECT time_slot FROM bookings WHERE booking_date=? AND status NOT IN ('cancelled')"
    );
    $stmt->bind_param('s', $date);
    $stmt->execute();
    $result  = $stmt->get_result();
    $booked  = array_column($result->fetch_all(MYSQLI_ASSOC), 'time_slot');
    $stmt->close();

    $output = [];
    foreach ($slots as $slot) {
        $output[] = [
            'time'      => $slot,
            'available' => !in_array($slot, $booked),
            'booked'    => in_array($slot, $booked),
        ];
    }
    return $output;
}

/* ── Notifications ────────────────────────────────────────── */
function sendNotificationSMS(string $phone, string $message): bool {
    /*
     * Uncomment & configure one of the SMS APIs below when ready.
     *
     * ── Fast2SMS ──
     * $key = 'YOUR_FAST2SMS_API_KEY';
     * $url = "https://www.fast2sms.com/dev/bulkV2?authorization=$key"
     *       . "&route=q&message=".urlencode($message)."&flash=0&numbers=$phone";
     * @file_get_contents($url);
     *
     * ── MSG91 ──
     * (Use MSG91 SDK or REST API)
     */
    return true; // placeholder
}

function sendBookingEmail(string $to, string $subject, string $html): bool {
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Style Trends Studio <noreply@styletrendsstudio.in>\r\n";
    $headers .= "Reply-To: styletrendsstudio@gmail.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    return @mail($to, $subject, $html, $headers);
}

function notifyBookingConfirmed(array $booking): void {
    // SMS to customer
    $msg = "Hi {$booking['customer_name']}! Booking CONFIRMED at Style Trends Studio."
         . " Date: " . date('d M', strtotime($booking['booking_date']))
         . " @ {$booking['time_slot']}. Ref: {$booking['booking_ref']}. Call 9709864233.";
    sendNotificationSMS($booking['customer_phone'], $msg);

    // Email to customer
    if (!empty($booking['customer_email'])) {
        $html = emailBookingConfirmed($booking);
        sendBookingEmail(
            $booking['customer_email'],
            "Booking Confirmed – {$booking['booking_ref']} | Style Trends Studio",
            $html
        );
    }

    // SMS + Email to owner
    $ownerMsg = "NEW BOOKING: {$booking['customer_name']} | {$booking['customer_phone']}"
              . " | {$booking['service_name']} | " . date('d M', strtotime($booking['booking_date']))
              . " {$booking['time_slot']} | Ref: {$booking['booking_ref']}";
    sendNotificationSMS(OWNER_PHONE, $ownerMsg);
    $ownerHtml = emailOwnerNewBooking($booking);
    sendBookingEmail(
        OWNER_EMAIL,
        "New Booking – {$booking['booking_ref']} | {$booking['customer_name']}",
        $ownerHtml
    );
}

function notifyBookingCancelled(array $booking): void {
    $msg = "Hi {$booking['customer_name']}! Your booking {$booking['booking_ref']} at"
         . " Style Trends Studio has been CANCELLED. Call 9709864233 to rebook.";
    sendNotificationSMS($booking['customer_phone'], $msg);
    if (!empty($booking['customer_email'])) {
        $html = emailBookingCancelled($booking);
        sendBookingEmail(
            $booking['customer_email'],
            "Booking Cancelled – {$booking['booking_ref']} | Style Trends Studio",
            $html
        );
    }
}
