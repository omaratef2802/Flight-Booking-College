<?php
require_once "includes/functions.php";
if(!logged_in()){set_flash("Please log in before booking.","warning");redirect("account.php?action=login");}
if($_SERVER["REQUEST_METHOD"]!=="POST")redirect("index.php");verify_csrf();
$flightId=(int)($_POST["flight_id"]??0);$passengers=(int)($_POST["passengers"]??1);
if($flightId<1||$passengers<1||$passengers>6){set_flash("Invalid booking details.","danger");redirect("index.php");}
mysqli_begin_transaction($conn);
try{
$stmt=mysqli_prepare($conn,"SELECT price,seats_available,status,departure_at FROM flights WHERE id=? FOR UPDATE");mysqli_stmt_bind_param($stmt,"i",$flightId);mysqli_stmt_execute($stmt);$flight=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));mysqli_stmt_close($stmt);
if(!$flight||$flight["status"]!=="Scheduled"||(int)$flight["seats_available"]<$passengers||strtotime($flight["departure_at"])<=time())throw new Exception("This flight is no longer available.");
$uid=user_id();$u=mysqli_prepare($conn,"SELECT full_name,email,phone FROM users WHERE id=?");mysqli_stmt_bind_param($u,"i",$uid);mysqli_stmt_execute($u);$user=mysqli_fetch_assoc(mysqli_stmt_get_result($u));mysqli_stmt_close($u);
$ref=new_reference();$total=(float)$flight["price"]*$passengers;
$ins=mysqli_prepare($conn,"INSERT INTO bookings(booking_reference,user_id,flight_id,passenger_name,passenger_email,passenger_phone,passengers,total_price) VALUES(?,?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($ins,"siisssid",$ref,$uid,$flightId,$user["full_name"],$user["email"],$user["phone"],$passengers,$total);
if(!mysqli_stmt_execute($ins))throw new Exception("Could not save booking.");$bookingId=mysqli_insert_id($conn);mysqli_stmt_close($ins);
$up=mysqli_prepare($conn,"UPDATE flights SET seats_available=seats_available-? WHERE id=?");mysqli_stmt_bind_param($up,"ii",$passengers,$flightId);mysqli_stmt_execute($up);mysqli_stmt_close($up);
mysqli_commit($conn);redirect("payment.php?booking_id=".$bookingId);
}catch(Exception $ex){mysqli_rollback($conn);set_flash($ex->getMessage(),"danger");redirect("index.php");}
?>