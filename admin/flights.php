<?php
require_once __DIR__ . "/../includes/functions.php";
require_admin();$pageTitle="Manage flights";$basePrefix="../";$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
verify_csrf();$action=$_POST["action"]??"add";
if($action==="cancel"){
$id=(int)($_POST["flight_id"]??0);$s=mysqli_prepare($conn,"UPDATE flights SET status='Cancelled' WHERE id=?");mysqli_stmt_bind_param($s,"i",$id);mysqli_stmt_execute($s);mysqli_stmt_close($s);set_flash("Flight has been cancelled.");redirect("flights.php");
}
$number=strtoupper(trim($_POST["flight_number"]??""));$airline=(int)($_POST["airline_id"]??0);$from=(int)($_POST["departure_airport_id"]??0);$to=(int)($_POST["arrival_airport_id"]??0);
$depart=trim($_POST["departure_at"]??"");$arrive=trim($_POST["arrival_at"]??"");$price=(float)($_POST["price"]??0);$seats=(int)($_POST["total_seats"]??0);
if(!$number||!$airline||!$from||!$to||$from===$to||!$depart||!$arrive||strtotime($arrive)<=strtotime($depart)||$price<=0||$seats<1){
$error="Complete all fields. Choose different airports and make sure arrival is after departure.";
}else{
$departAt=date("Y-m-d H:i:s",strtotime($depart));$arriveAt=date("Y-m-d H:i:s",strtotime($arrive));
$s=mysqli_prepare($conn,"INSERT INTO flights(flight_number,airline_id,departure_airport_id,arrival_airport_id,departure_at,arrival_at,price,total_seats,seats_available,status) VALUES(?,?,?,?,?,?,?,?,?,'Scheduled')");
mysqli_stmt_bind_param($s,"siiissdii",$number,$airline,$from,$to,$departAt,$arriveAt,$price,$seats,$seats);
if(mysqli_stmt_execute($s)){mysqli_stmt_close($s);set_flash("Flight added successfully.");redirect("flights.php");}
$error="Could not add flight. Check the flight number and try again.";mysqli_stmt_close($s);
}
}
$airlines=[];$r=mysqli_query($conn,"SELECT id,name,code FROM airlines ORDER BY name");while($x=mysqli_fetch_assoc($r))$airlines[]=$x;
$airports=[];$r=mysqli_query($conn,"SELECT id,code,city FROM airports ORDER BY city");while($x=mysqli_fetch_assoc($r))$airports[]=$x;
$sql="SELECT f.*,al.name airline_name,dep.code dep_code,arr.code arr_code FROM flights f JOIN airlines al ON al.id=f.airline_id JOIN airports dep ON dep.id=f.departure_airport_id JOIN airports arr ON arr.id=f.arrival_airport_id ORDER BY f.departure_at DESC";
$results=mysqli_query($conn,$sql);include __DIR__ . "/../includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Manage flights</h1><p>Add flight schedules and cancel services.</p></div></section>
<section class="page-content"><div class="container admin-layout">
<aside class="admin-menu"><a href="dashboard.php">Dashboard</a><a href="flights.php">Flights</a><a href="airports.php">Airports</a><a href="airlines.php">Airlines</a><a href="bookings.php">Bookings</a></aside>
<div>
<div class="panel"><h2>Add a flight</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="flights.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add">
<div class="field"><label>Flight number</label><input name="flight_number" placeholder="MS950" required></div>
<div class="field"><label>Airline</label><select name="airline_id" required><option value="">Choose airline</option><?php foreach($airlines as $a): ?><option value="<?= (int)$a["id"] ?>"><?= e($a["name"]) ?> (<?= e($a["code"]) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>Departure airport</label><select name="departure_airport_id" required><option value="">Choose airport</option><?php foreach($airports as $a): ?><option value="<?= (int)$a["id"] ?>"><?= e($a["city"]) ?> (<?= e($a["code"]) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>Arrival airport</label><select name="arrival_airport_id" required><option value="">Choose airport</option><?php foreach($airports as $a): ?><option value="<?= (int)$a["id"] ?>"><?= e($a["city"]) ?> (<?= e($a["code"]) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>Departure date and time</label><input type="datetime-local" name="departure_at" required></div>
<div class="field"><label>Arrival date and time</label><input type="datetime-local" name="arrival_at" required></div>
<div class="field"><label>Price (EGP)</label><input type="number" name="price" min="1" step="0.01" required></div>
<div class="field"><label>Total seats</label><input type="number" name="total_seats" min="1" max="1000" value="180" required></div>
<button class="btn" type="submit">Add flight</button></form></div>
<br><div class="section-head"><div><h2>Flight schedule</h2><p>Existing flights and current availability.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Flight</th><th>Airline</th><th>Route</th><th>Departure</th><th>Price</th><th>Seats</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while($f=mysqli_fetch_assoc($results)): ?><tr><td><strong><?= e($f["flight_number"]) ?></strong></td><td><?= e($f["airline_name"]) ?></td><td><?= e($f["dep_code"]) ?> → <?= e($f["arr_code"]) ?></td><td><?= date("d M Y H:i",strtotime($f["departure_at"])) ?></td><td><?= money($f["price"]) ?></td><td><?= (int)$f["seats_available"] ?></td><td><?= e($f["status"]) ?></td><td><?php if($f["status"]!=="Cancelled"): ?><form method="post" action="flights.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="cancel"><input type="hidden" name="flight_id" value="<?= (int)$f["id"] ?>"><button class="btn btn-danger" type="submit">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div>
</div></div></section>
<?php include __DIR__ . "/../includes/footer.php"; ?>