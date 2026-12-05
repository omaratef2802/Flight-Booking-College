<?php
require_once "config/db.php";
$required = ["users", "airlines", "airports", "flights", "bookings", "booking_passengers", "payments"];
$checks = [];
foreach ($required as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $table) . "'");
    $checks[$table] = $result && mysqli_num_rows($result) > 0;
}
$allReady = !in_array(false, $checks, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>System check | SkyWay</title>
<style>
body{margin:0;padding:36px 18px;background:#f3f6fc;color:#192642;font-family:Arial,sans-serif}
main{max-width:760px;margin:5vh auto;padding:30px;background:#fff;border:1px solid #e1e8f2;border-radius:18px;box-shadow:0 16px 40px #19315b12}
h1{margin-top:0}.muted{color:#68758d;line-height:1.6}
table{width:100%;border-collapse:collapse;margin:22px 0}td{padding:12px;border-bottom:1px solid #e5eaf2}
.good{color:#14734d;font-weight:bold}.bad{color:#b53345;font-weight:bold}
a{color:#2656d8}code{padding:3px 6px;border-radius:5px;background:#edf2fb}
</style>
</head>
<body>
<main>
<h1>SkyWay system check</h1>
<p class="muted">This page checks the local PHP and MySQL setup. It does not change your existing project data.</p>
<table>
<tr><td>PHP version</td><td><?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, "UTF-8") ?></td></tr>
<tr><td>MySQLi extension</td><td class="good">Loaded</td></tr>
<tr><td>MySQL connection</td><td class="good">Connected</td></tr>
<tr><td>MySQL port</td><td><?= (int)$dbPort ?></td></tr>
<tr><td>Project database</td><td><code>flight_booking_v2</code></td></tr>
<?php foreach ($checks as $table => $ready): ?>
<tr><td>Table: <?= htmlspecialchars($table, ENT_QUOTES, "UTF-8") ?></td><td class="<?= $ready ? "good" : "bad" ?>"><?= $ready ? "Found" : "Missing" ?></td></tr>
<?php endforeach; ?>
</table>
<?php if ($allReady): ?>
<p class="good">All database tables are ready. You can open the website.</p>
<p><a href="index.php">Open SkyWay Flight Booking</a></p>
<?php else: ?>
<p class="bad">The database is connected, but the schema is incomplete.</p>
<p class="muted">Open <a href="http://localhost/phpmyadmin">phpMyAdmin</a>, select <code>flight_booking_v2</code>, import <code>database/flight_booking.sql</code>, then reload this page.</p>
<?php endif; ?>
</main>
</body>
</html>