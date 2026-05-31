<?php
/**
 * Style Trends Studio – One-click Database Setup
 * Open this file in browser ONCE after uploading to server.
 * DELETE or rename this file after setup is complete!
 */
$step = $_GET['step'] ?? 'check';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Setup – Style Trends Studio</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:radial-gradient(ellipse at 30% 40%,#1a1200,#0a0a0a);min-height:100vh;font-family:Arial,sans-serif;display:flex;align-items:center;justify-content:center;padding:20px;}
.card{background:#1a1a1a;border:1px solid #C9A84C;border-radius:10px;max-width:680px;width:100%;overflow:hidden;}
.card-head{background:linear-gradient(135deg,#9A7430,#C9A84C);padding:24px 30px;text-align:center;}
.card-head h1{color:#000;font-size:22px;margin:0;}
.card-head p{color:#1a1000;font-size:12px;letter-spacing:2px;margin:5px 0 0;}
.card-body{padding:30px;}
.check-row{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #222;font-size:14px;}
.check-row:last-child{border-bottom:none;}
.ok{color:#27ae60;} .fail{color:#e74c3c;} .warn{color:#f39c12;}
.log{background:#111;border:1px solid #333;border-radius:4px;padding:16px;margin:16px 0;font-family:monospace;font-size:13px;color:#aaa;max-height:320px;overflow-y:auto;white-space:pre-wrap;}
.btn{display:inline-block;padding:12px 28px;background:linear-gradient(135deg,#9A7430,#C9A84C);color:#000;font-weight:700;text-decoration:none;border-radius:4px;border:none;cursor:pointer;font-size:14px;}
.btn-sm{padding:8px 18px;font-size:13px;}
.section-title{color:#C9A84C;font-size:12px;letter-spacing:2px;font-weight:700;text-transform:uppercase;margin:20px 0 10px;}
</style>
</head>
<body>
<div class="card">
  <div class="card-head">
    <h1>⚙ Style Trends Studio Setup</h1>
    <p>DATABASE INSTALLATION WIZARD</p>
  </div>
  <div class="card-body">
<?php
require_once 'includes/db.php';

if ($step === 'run') {
    $sql = file_get_contents('includes/install.sql');
    $db  = new mysqli(DB_HOST, DB_USER, DB_PASS);

    echo '<p class="section-title">Running SQL Statements…</p><div class="log">';

    if ($db->connect_error) {
        echo '✗ Cannot connect to MySQL: ' . $db->connect_error;
    } else {
        $statements = array_filter(
            array_map('trim', preg_split('/;\s*\n/', $sql)),
            fn($s) => strlen($s) > 3
        );
        $ok = 0; $fail = 0;
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if (!$stmt) continue;
            if ($db->multi_query($stmt)) {
                do { $db->use_result(); } while ($db->more_results() && $db->next_result());
                echo "✓ OK\n";
                $ok++;
            } else {
                echo "✗ Error: " . $db->error . "\n";
                $fail++;
            }
        }
        echo "\n──────────────────\n";
        echo "Done: $ok succeeded, $fail failed.\n";
        if ($fail === 0) {
            echo "\n✅ Database installed successfully!\n";
            echo "Default admin login:\n  Username: admin\n  Password: Admin@123\n";
        }
    }
    echo '</div>';
    echo '<p style="color:#aaa;font-size:13px;margin-bottom:20px;">⚠ <strong style="color:#e74c3c;">IMPORTANT:</strong> Delete or rename <code>setup.php</code> from your server after setup!</p>';
    echo '<a href="admin/login.php" class="btn">Go to Admin Login →</a>';

} else {
    // Check prerequisites
    $checks = [
        ['PHP Version ≥ 7.4', PHP_VERSION_ID >= 70400, PHP_VERSION],
        ['MySQLi Extension', extension_loaded('mysqli'), extension_loaded('mysqli') ? 'Loaded' : 'Missing'],
        ['mbstring Extension', extension_loaded('mbstring'), extension_loaded('mbstring') ? 'Loaded' : 'Missing'],
        ['include/install.sql exists', file_exists('includes/install.sql'), file_exists('includes/install.sql') ? 'Found' : 'Missing'],
        ['MySQL Connection', (bool)@(new mysqli(DB_HOST,DB_USER,DB_PASS)), 'Using: '.DB_HOST.' / '.DB_NAME],
        ['assets/images writable', is_writable('assets/images'), is_writable('assets/images') ? 'Writable' : 'Not writable'],
    ];

    echo '<p class="section-title">Pre-installation Checks</p>';
    $allOk = true;
    foreach ($checks as [$label, $pass, $detail]) {
        $icon  = $pass ? '<i class="fas fa-check-circle ok"></i>' : '<i class="fas fa-times-circle fail"></i>';
        $color = $pass ? '#aaa' : '#e74c3c';
        echo "<div class='check-row'>$icon <span style='flex:1;color:$color;'>$label</span><span style='font-size:12px;color:#666;'>$detail</span></div>";
        if (!$pass) $allOk = false;
    }

    echo '<div style="margin-top:24px;">';
    if ($allOk) {
        echo '<p style="color:#aaa;font-size:14px;margin-bottom:16px;">All checks passed! Click below to install the database.</p>';
        echo '<a href="setup.php?step=run" class="btn"><i class="fas fa-database"></i> Install Database Now</a>';
    } else {
        echo '<p style="color:#e74c3c;font-size:14px;">Please fix the issues above before proceeding.</p>';
    }
    echo '</div>';
}
?>
  </div>
</div>
</body>
</html>
