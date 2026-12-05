<?php
require_once "includes/functions.php";
$id=(int)($_GET["id"]??0); $passengers=(int)($_GET["passengers"]??1);
if($passengers<1||$passengers>6)$passengers=1;
$sql="SELECT f.*,al.name airline_name,al.code airline_code,dep.city departure_city,dep.code departure_code,arr.city arrival_city,arr.code arrival_code
FROM flights f JOIN airlines al ON al.id=f.airline_id JOIN airports dep ON dep.id=f.departure_airport_id JOIN airports arr ON arr.id=f.arrival_airport_id WHERE f.id=? LIMIT 1";
$stmt=mysqli_prepare($conn,$sql); mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); $flight=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); mysqli_stmt_close($stmt);
if(!$flight){set_flash("Flight not found.","danger");redirect("index.php");}
$pageTitle="Flight details"; include "includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Flight details</h1><p>Review your route and fare before booking.</p></div></section>
<section class="page-content"><div class="container content-grid"><div class="panel">
<div class="airline"><div class="airline-mark"><?= e($flight["airline_code"]) ?></div><div><strong><?= e($flight["airline_name"]) ?></strong><span class="muted"><?= e($flight["flight_number"]) ?></span></div></div>
<div class="ticket-route"><div><strong><?= e($flight["departure_code"]) ?></strong><b><?= e($flight["departure_city"]) ?></b><span class="muted"><?= date("d M Y · H:i",strtotime($flight["departure_at"])) ?></span></div><div>✈</div><div><strong><?= e($flight["arrival_code"]) ?></strong><b><?= e($flight["arrival_city"]) ?></b><span class="muted"><?= date("d M Y · H:i",strtotime($flight["arrival_at"])) ?></span></div></div>
<div class="summary-row"><span class="muted">Status</span><strong><?= e($flight["status"]) ?></strong></div><div class="summary-row"><span class="muted">Available seats</span><strong><?= (int)$flight["seats_available"] ?></strong></div>
</div><aside class="panel"><h2>Fare summary</h2><div class="summary-row"><span>Price per passenger</span><strong><?= money($flight["price"]) ?></strong></div><div class="summary-row"><span>Passengers</span><strong><?= $passengers ?></strong></div><div class="summary-row"><strong>Total</strong><strong><?= money($flight["price"]*$passengers) ?></strong></div>
<?php if($flight["status"]!=="Scheduled"||(int)$flight["seats_available"]<$passengers||strtotime($flight["departure_at"])<=time()): ?><p class="alert alert-warning">This flight is not available for the selected passenger count.</p>
<?php else: ?><form action="booking.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="flight_id" value="<?= (int)$flight["id"] ?>"><div class="field"><label>Passengers</label><select name="passengers"><?php for($i=1;$i<=6;$i++): ?><option value="<?= $i ?>" <?= $i===$passengers?"selected":"" ?>><?= $i ?></option><?php endfor; ?></select></div><button class="btn btn-block" type="submit">Continue to booking</button></form><?php endif; ?>
</aside></div></section>
<?php include "includes/footer.php"; ?>