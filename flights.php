<?php
require_once "includes/functions.php";
$pageTitle="Available flights";
$origin=strtoupper(trim($_GET["origin"]??"")); $destination=strtoupper(trim($_GET["destination"]??""));
$date=trim($_GET["departure_date"]??""); $passengers=(int)($_GET["passengers"]??1);
if($passengers<1||$passengers>6)$passengers=1;
$flights=[]; $error="";
if(!$origin||!$destination||!$date)$error="Choose a departure airport, destination and travel date.";
elseif($origin===$destination)$error="Departure and destination airports must be different.";
else{
$sql="SELECT f.*,al.name airline_name,al.code airline_code,dep.city departure_city,dep.code departure_code,arr.city arrival_city,arr.code arrival_code
FROM flights f JOIN airlines al ON al.id=f.airline_id JOIN airports dep ON dep.id=f.departure_airport_id JOIN airports arr ON arr.id=f.arrival_airport_id
WHERE f.status='Scheduled' AND DATE(f.departure_at)=? AND dep.code=? AND arr.code=? AND f.seats_available>=? AND f.departure_at>NOW() ORDER BY f.departure_at";
$stmt=mysqli_prepare($conn,$sql); mysqli_stmt_bind_param($stmt,"sssi",$date,$origin,$destination,$passengers); mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt); while($row=mysqli_fetch_assoc($res))$flights[]=$row; mysqli_stmt_close($stmt);
}
include "includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Available flights</h1><p><?= e($origin) ?> to <?= e($destination) ?> · <?= e($date) ?> · <?= $passengers ?> passenger(s)</p></div></section>
<section class="page-content"><div class="container">
<?php if($error): ?><div class="alert alert-warning"><?= e($error) ?></div><a class="btn btn-secondary" href="index.php">Back to search</a>
<?php elseif(!$flights): ?><div class="empty-state"><div class="empty-icon">✈</div><h2>No flights found</h2><p class="muted">No scheduled flights match these details. Try another date or route.</p><a class="btn" href="index.php">Search again</a></div>
<?php else: ?><div class="section-head"><div><h2><?= count($flights) ?> flight(s) found</h2><p>Choose a flight to see details and continue.</p></div></div><div class="flight-list">
<?php foreach($flights as $f): ?><article class="flight-card">
<div class="airline"><div class="airline-mark"><?= e($f["airline_code"]) ?></div><div><strong><?= e($f["airline_name"]) ?></strong><span class="muted"><?= e($f["flight_number"]) ?></span></div></div>
<div class="route"><div><strong><?= date("H:i",strtotime($f["departure_at"])) ?></strong><span class="muted"><?= e($f["departure_code"]) ?></span></div><div class="route-line"></div><div><strong><?= date("H:i",strtotime($f["arrival_at"])) ?></strong><span class="muted"><?= e($f["arrival_code"]) ?></span></div></div>
<div class="flight-price"><div><strong><?= money($f["price"]) ?></strong><span class="muted"><?= (int)$f["seats_available"] ?> seats available</span></div><a class="btn" href="flight-details.php?id=<?= (int)$f["id"] ?>&passengers=<?= $passengers ?>">View flight</a></div>
</article><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php include "includes/footer.php"; ?>