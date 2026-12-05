<?php
require_once "includes/functions.php";
if(!logged_in()){set_flash("Log in to continue.","warning");redirect("account.php?action=login");}
if($_SERVER["REQUEST_METHOD"]==="POST"){
verify_csrf();$bookingId=(int)($_POST["booking_id"]??0);$method=$_POST["payment_method"]??"";$result=$_POST["payment_result"]??"";
if(!in_array($method,["Card","Bank Transfer","Wallet"],true)||!in_array($result,["success","failed"],true)){set_flash("Invalid demo payment.","danger");redirect("my-bookings.php");}
mysqli_begin_transaction($conn);
try{
$uid=user_id();$s=mysqli_prepare($conn,"SELECT id,flight_id,passengers,booking_status,payment_status FROM bookings WHERE id=? AND user_id=? FOR UPDATE");mysqli_stmt_bind_param($s,"ii",$bookingId,$uid);mysqli_stmt_execute($s);$b=mysqli_fetch_assoc(mysqli_stmt_get_result($s));mysqli_stmt_close($s);
if(!$b||$b["booking_status"]!=="Pending"||$b["payment_status"]!=="Pending")throw new Exception("This booking cannot be paid again.");
$pstatus=$result==="success"?"Completed":"Failed";$bstatus=$result==="success"?"Confirmed":"Cancelled";$tx="DEMO-".strtoupper(bin2hex(random_bytes(5)));
$p=mysqli_prepare($conn,"INSERT INTO payments(booking_id,payment_method,transaction_reference,amount,payment_status) SELECT id,?,?,total_price,? FROM bookings WHERE id=?");mysqli_stmt_bind_param($p,"sssi",$method,$tx,$pstatus,$bookingId);if(!mysqli_stmt_execute($p))throw new Exception("Could not save payment result.");mysqli_stmt_close($p);
$up=mysqli_prepare($conn,"UPDATE bookings SET booking_status=?,payment_status=? WHERE id=?");mysqli_stmt_bind_param($up,"ssi",$bstatus,$pstatus,$bookingId);mysqli_stmt_execute($up);mysqli_stmt_close($up);
if($result==="failed"){$restore=mysqli_prepare($conn,"UPDATE flights SET seats_available=seats_available+? WHERE id=?");mysqli_stmt_bind_param($restore,"ii",$b["passengers"],$b["flight_id"]);mysqli_stmt_execute($restore);mysqli_stmt_close($restore);}
mysqli_commit($conn);set_flash($result==="success"?"Demo payment completed. Booking confirmed.":"Payment failed. Booking cancelled and seats released.",$result==="success"?"success":"warning");redirect("my-bookings.php");
}catch(Exception $ex){mysqli_rollback($conn);set_flash($ex->getMessage(),"danger");redirect("my-bookings.php");}
}
$bookingId=(int)($_GET["booking_id"]??0);$uid=user_id();
$sql="SELECT b.*,f.flight_number,f.departure_at,dep.code dep_code,arr.code arr_code FROM bookings b JOIN flights f ON f.id=b.flight_id JOIN airports dep ON dep.id=f.departure_airport_id JOIN airports arr ON arr.id=f.arrival_airport_id WHERE b.id=? AND b.user_id=? LIMIT 1";
$s=mysqli_prepare($conn,$sql);mysqli_stmt_bind_param($s,"ii",$bookingId,$uid);mysqli_stmt_execute($s);$booking=mysqli_fetch_assoc(mysqli_stmt_get_result($s));mysqli_stmt_close($s);
if(!$booking||$booking["booking_status"]!=="Pending"){set_flash("Pending booking not found.","danger");redirect("my-bookings.php");}
$pageTitle="Demo payment";include "includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Complete your payment</h1><p>Demo checkout · No real payment will be taken.</p></div></section>
<section class="page-content"><div class="container content-grid"><div class="panel"><h2>Choose demo payment method</h2><form method="post" action="payment.php">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="booking_id" value="<?= (int)$booking["id"] ?>">
<div class="field"><label>Payment method</label><select name="payment_method"><option>Card</option><option>Bank Transfer</option><option>Wallet</option></select></div>
<div class="field"><label>Simulated result</label><select name="payment_result"><option value="success">Successful payment</option><option value="failed">Failed payment</option></select></div>
<div class="note">This is a college-project simulation. Do not enter real card or bank details.</div><p><button class="btn btn-block" type="submit">Confirm demo payment</button></p></form></div>
<aside class="panel"><h2>Booking summary</h2><div class="summary-row"><span>Reference</span><strong><?= e($booking["booking_reference"]) ?></strong></div><div class="summary-row"><span>Flight</span><strong><?= e($booking["flight_number"]) ?></strong></div><div class="summary-row"><span>Route</span><strong><?= e($booking["dep_code"]) ?> → <?= e($booking["arr_code"]) ?></strong></div><div class="summary-row"><span>Departure</span><strong><?= date("d M Y · H:i",strtotime($booking["departure_at"])) ?></strong></div><div class="summary-row"><strong>Total</strong><strong><?= money($booking["total_price"]) ?></strong></div></aside>
</div></section><?php include "includes/footer.php"; ?>