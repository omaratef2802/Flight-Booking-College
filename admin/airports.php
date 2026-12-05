<?php
require_once __DIR__ . "/../includes/functions.php";
require_admin();$pageTitle="Manage airports";$basePrefix="../";$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
verify_csrf();$code=strtoupper(trim($_POST["code"]??""));$name=trim($_POST["name"]??"");$city=trim($_POST["city"]??"");$country=trim($_POST["country"]??"");
if(!preg_match("/^[A-Z]{3}$/",$code)||!$name||!$city||!$country)$error="Enter a valid 3-letter airport code and complete details.";
else{$s=mysqli_prepare($conn,"INSERT INTO airports(code,name,city,country) VALUES(?,?,?,?)");mysqli_stmt_bind_param($s,"ssss",$code,$name,$city,$country);if(mysqli_stmt_execute($s)){mysqli_stmt_close($s);set_flash("Airport added.");redirect("airports.php");}$error="Could not add airport. The code may already exist.";mysqli_stmt_close($s);}
}
$results=mysqli_query($conn,"SELECT * FROM airports ORDER BY country,city");include __DIR__ . "/../includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Airports</h1><p>Maintain the airport directory used by flight routes.</p></div></section>
<section class="page-content"><div class="container admin-layout"><aside class="admin-menu"><a href="dashboard.php">Dashboard</a><a href="flights.php">Flights</a><a href="airports.php">Airports</a><a href="airlines.php">Airlines</a><a href="bookings.php">Bookings</a></aside><div>
<div class="panel"><h2>Add airport</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="airports.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Airport code (IATA)</label><input name="code" maxlength="3" placeholder="CAI" required></div><div class="field"><label>Airport name</label><input name="name" required></div><div class="field"><label>City</label><input name="city" required></div><div class="field"><label>Country</label><input name="country" required></div><button class="btn" type="submit">Add airport</button></form></div>
<br><div class="table-wrap"><table><thead><tr><th>Code</th><th>Airport</th><th>City</th><th>Country</th></tr></thead><tbody><?php while($a=mysqli_fetch_assoc($results)): ?><tr><td><strong><?= e($a["code"]) ?></strong></td><td><?= e($a["name"]) ?></td><td><?= e($a["city"]) ?></td><td><?= e($a["country"]) ?></td></tr><?php endwhile; ?></tbody></table></div>
</div></div></section><?php include __DIR__ . "/../includes/footer.php"; ?>