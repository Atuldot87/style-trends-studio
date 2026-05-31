<?php
/**
 * Style Trends Studio – Email Templates
 * All outgoing HTML email bodies are generated here.
 */

function emailBookingConfirmed(array $b): string {
    $ref     = htmlspecialchars($b['booking_ref']);
    $name    = htmlspecialchars($b['customer_name']);
    $service = htmlspecialchars($b['service_name'] ?? 'General Service');
    $date    = date('D, d M Y', strtotime($b['booking_date']));
    $slot    = htmlspecialchars($b['time_slot']);
    $pay     = ucfirst(str_replace('_',' ', $b['payment_mode'] ?? 'pay on arrival'));

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking Confirmed – Style Trends Studio</title></head>
<body style="margin:0;padding:0;background:#0f0f0f;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#0f0f0f;padding:30px 0;">
  <tr><td align="center">
  <table width="560" cellpadding="0" cellspacing="0" style="background:#1a1a1a;border:1px solid #C9A84C;border-radius:8px;overflow:hidden;max-width:560px;width:100%;">
    <!-- Header -->
    <tr><td style="background:linear-gradient(135deg,#9A7430,#C9A84C,#9A7430);padding:28px 30px;text-align:center;">
      <h1 style="margin:0;color:#000;font-size:22px;font-family:Georgia,serif;letter-spacing:1px;">✓ Booking Confirmed!</h1>
      <p style="margin:6px 0 0;color:#1a1a00;font-size:12px;letter-spacing:3px;">STYLE TRENDS STUDIO · UNISEX SALON</p>
    </td></tr>
    <!-- Body -->
    <tr><td style="padding:30px;">
      <p style="color:#ccc;font-size:15px;margin:0 0 8px;">Dear <strong style="color:#C9A84C;">$name</strong>,</p>
      <p style="color:#aaa;font-size:14px;line-height:1.6;margin:0 0 24px;">Your appointment at <strong>Style Trends Studio</strong> has been confirmed. We look forward to making you look and feel amazing!</p>
      <!-- Details Box -->
      <table width="100%" cellpadding="0" cellspacing="0" style="background:#111;border:1px solid rgba(201,168,76,0.3);border-radius:6px;margin-bottom:24px;">
        <tr><td colspan="2" style="background:rgba(201,168,76,0.12);padding:10px 16px;font-size:11px;letter-spacing:2px;font-weight:700;color:#C9A84C;text-transform:uppercase;">Appointment Details</td></tr>
        <tr><td style="padding:10px 16px;color:#888;font-size:13px;border-bottom:1px solid #222;width:40%;">Booking Ref</td><td style="padding:10px 16px;color:#C9A84C;font-weight:700;font-size:13px;border-bottom:1px solid #222;">$ref</td></tr>
        <tr><td style="padding:10px 16px;color:#888;font-size:13px;border-bottom:1px solid #222;">Service</td><td style="padding:10px 16px;color:#fff;font-size:13px;border-bottom:1px solid #222;">$service</td></tr>
        <tr><td style="padding:10px 16px;color:#888;font-size:13px;border-bottom:1px solid #222;">Date</td><td style="padding:10px 16px;color:#fff;font-size:13px;border-bottom:1px solid #222;">$date</td></tr>
        <tr><td style="padding:10px 16px;color:#888;font-size:13px;border-bottom:1px solid #222;">Time Slot</td><td style="padding:10px 16px;color:#fff;font-size:13px;border-bottom:1px solid #222;">$slot</td></tr>
        <tr><td style="padding:10px 16px;color:#888;font-size:13px;">Payment</td><td style="padding:10px 16px;color:#fff;font-size:13px;">$pay</td></tr>
      </table>
      <!-- Tips -->
      <p style="color:#888;font-size:13px;line-height:1.6;margin:0 0 20px;">
        🕐 Please arrive <strong style="color:#C9A84C;">5 minutes early</strong> for your appointment.<br>
        📞 To reschedule or cancel, call us at <a href="tel:9709864233" style="color:#C9A84C;">9709864233</a><br>
        📍 Hatiya Gachhi, Above Killer Showroom, Saharsa, Bihar – 852201
      </p>
      <!-- CTA -->
      <table cellpadding="0" cellspacing="0" style="margin:0 auto 16px;">
        <tr><td style="background:linear-gradient(135deg,#9A7430,#C9A84C);border-radius:4px;padding:12px 28px;text-align:center;">
          <a href="tel:9709864233" style="color:#000;text-decoration:none;font-weight:700;font-size:14px;letter-spacing:1px;">📞 Call Us Anytime</a>
        </td></tr>
      </table>
    </td></tr>
    <!-- Footer -->
    <tr><td style="background:#111;padding:18px 30px;text-align:center;border-top:1px solid rgba(201,168,76,0.2);">
      <p style="margin:0;color:#C9A84C;font-size:13px;font-weight:700;">✦ Style Trends Studio ✦</p>
      <p style="margin:4px 0 0;color:#555;font-size:11px;">Hair · Beauty · Makeup · Skin | Saharsa, Bihar</p>
    </td></tr>
  </table>
  </td></tr>
</table>
</body></html>
HTML;
}

function emailBookingCancelled(array $b): string {
    $ref  = htmlspecialchars($b['booking_ref']);
    $name = htmlspecialchars($b['customer_name']);
    $date = date('D, d M Y', strtotime($b['booking_date']));
    $slot = htmlspecialchars($b['time_slot']);
    return <<<HTML
<!DOCTYPE html><html><body style="background:#0f0f0f;font-family:Arial,sans-serif;padding:30px;">
<div style="max-width:520px;margin:auto;background:#1a1a1a;border:1px solid #C9A84C;border-radius:8px;overflow:hidden;">
  <div style="background:linear-gradient(135deg,#9A7430,#C9A84C);padding:20px;text-align:center;">
    <h2 style="color:#000;margin:0;font-family:Georgia,serif;">Booking Cancelled</h2>
    <p style="color:#1a1000;font-size:11px;letter-spacing:3px;margin:4px 0 0;">STYLE TRENDS STUDIO</p>
  </div>
  <div style="padding:28px;">
    <p style="color:#ccc;">Dear <strong style="color:#C9A84C;">$name</strong>,</p>
    <p style="color:#aaa;font-size:14px;">Your booking <strong style="color:#C9A84C;">$ref</strong> for <strong>$date</strong> at <strong>$slot</strong> has been successfully cancelled.</p>
    <p style="color:#aaa;font-size:14px;">We hope to serve you again soon. Call <a href="tel:9709864233" style="color:#C9A84C;">9709864233</a> to make a new appointment.</p>
  </div>
  <div style="background:#111;padding:14px;text-align:center;border-top:1px solid rgba(201,168,76,0.2);">
    <p style="color:#555;font-size:11px;margin:0;">Style Trends Studio · Saharsa, Bihar</p>
  </div>
</div></body></html>
HTML;
}

function emailOwnerNewBooking(array $b): string {
    $ref   = htmlspecialchars($b['booking_ref']);
    $name  = htmlspecialchars($b['customer_name']);
    $phone = htmlspecialchars($b['customer_phone']);
    $svc   = htmlspecialchars($b['service_name'] ?? '—');
    $date  = date('D, d M Y', strtotime($b['booking_date']));
    $slot  = htmlspecialchars($b['time_slot']);
    return <<<HTML
<!DOCTYPE html><html><body style="background:#0f0f0f;font-family:Arial;padding:20px;">
<div style="max-width:500px;margin:auto;background:#1a1a1a;border:1px solid #C9A84C;border-radius:6px;overflow:hidden;">
  <div style="background:#C9A84C;padding:14px 20px;">
    <h2 style="color:#000;margin:0;font-size:16px;">🔔 New Booking Received</h2>
  </div>
  <div style="padding:20px;">
    <table width="100%" style="border-collapse:collapse;">
      <tr><td style="color:#888;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">Booking Ref</td><td style="color:#C9A84C;font-weight:700;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">$ref</td></tr>
      <tr><td style="color:#888;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">Customer</td><td style="color:#fff;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">$name</td></tr>
      <tr><td style="color:#888;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">Phone</td><td style="color:#fff;padding:7px 0;border-bottom:1px solid #222;font-size:13px;"><a href="tel:$phone" style="color:#C9A84C;">$phone</a></td></tr>
      <tr><td style="color:#888;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">Service</td><td style="color:#fff;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">$svc</td></tr>
      <tr><td style="color:#888;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">Date</td><td style="color:#fff;padding:7px 0;border-bottom:1px solid #222;font-size:13px;">$date</td></tr>
      <tr><td style="color:#888;padding:7px 0;font-size:13px;">Time</td><td style="color:#C9A84C;font-weight:700;padding:7px 0;font-size:13px;">$slot</td></tr>
    </table>
    <a href="admin/bookings.php" style="display:inline-block;margin-top:16px;background:#C9A84C;color:#000;padding:10px 20px;border-radius:4px;text-decoration:none;font-weight:700;font-size:13px;">View in Admin Panel</a>
  </div>
</div></body></html>
HTML;
}
