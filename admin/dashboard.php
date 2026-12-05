<?php
require_once __DIR__ . "/../includes/functions.php";
require_admin();$pageTitle="Admin dashboard";$basePrefix="../";
function table_count($conn,$table){$allowed=["users","flights","airports","airlines","bookings"];if(!in_array($table,$allowed,true))return 0;$r=mysqli_query($conn,"SELECT COUNT(*) total FROM ".$table);$x=mysqli_fetch_assoc($r);return (int)$x["total"];}
$users=table_count($conn,"users");$flights=table_count($conn,"flights");$airports=table_count($conn,"airports");$bookings=table_count($conn,"bookings");
include __DIR__ . "/../includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Admin dashboard</h1><p>Manage the SkyWay flight booking system.</p></div></section>
<section class="page-content"><div class="container admin-layout">
<aside class="admin-menu"><a href="dashboard.php">Dashboard</a><a href="flights.php">Flights</a><a href="airports.php">Airports</a><a href="airlines.php">Airlines</a><a href="bookings.php">Bookings</a><a href="../index.php">View website</a></aside>
<div><div class="stats-grid">
<div class="stat-card"><span>Users</span><strong><?= $users ?></strong></div><div class="stat-card"><span>Flights</span><strong><?= $flights ?></strong></div><div class="stat-card"><span>Airports</span><strong><?= $airports ?></strong></div><div class="stat-card"><span>Bookings</span><strong><?= $bookings ?></strong></div>
</div><div class="panel"><h2>Welcome to SkyWay administration</h2><p class="muted">Create flight schedules, maintain airport and airline records, and review customer bookings.</p><div class="actions"><a class="btn" href="flights.php">Manage flights</a><a class="btn btn-secondary" href="bookings.php">Review bookings</a></div></div></div>
</div></section>
<?php include __DIR__ . "/../includes/footer.php"; ?>