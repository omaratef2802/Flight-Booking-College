<?php
require_once __DIR__ . "/../includes/functions.php";
require_admin();$pageTitle="Manage airlines";$basePrefix="../";$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
verify_csrf();$code=strtoupper(trim($_POST["code"]??""));$name=trim($_POST["name"]??"");$country=trim($_POST["country"]??"");
if(!preg_match("/^[A-Z0-9]{2,3}$/",$code)||!$name||!$country)$error="Enter a valid airline code, name and country.";
else{$s=mysqli_prepare($conn,"INSERT INTO airlines(code,name,country) VALUES(?,?,?)");mysqli_stmt_bind_param($s,"sss",$code,$name,$country);if(mysqli_stmt_execute($s)){mysqli_stmt_close($s);set_flash("Airline added.");redirect("airlines.php");}$error="Could not add airline. The code may already exist.";mysqli_stmt_close($s);}
}
$results=mysqli_query($conn,"SELECT * FROM airlines ORDER BY name");include __DIR__ . "/../includes/header.php";
?>
<section class="page-banner"><div class="container"><h1>Airlines</h1><p>Maintain the airline directory.</p></div></section>
<section class="page-content"><div class="container admin-layout"><aside class="admin-menu"><a href="dashboard.php">Dashboard</a><a href="flights.php">Flights</a><a href="airports.php">Airports</a><a href="airlines.php">Airlines</a><a href="bookings.php">Bookings</a></aside><div>
<div class="panel"><h2>Add airline</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="airlines.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Airline code</label><input name="code" maxlength="3" placeholder="MS" required></div><div class="field"><label>Airline name</label><input name="name" required></div><div class="field"><label>Country</label><input name="country" required></div><button class="btn" type="submit">Add airline</button></form></div>
<br><div class="table-wrap"><table><thead><tr><th>Code</th><th>Airline</th><th>Country</th></tr></thead><tbody><?php while($a=mysqli_fetch_assoc($results)): ?><tr><td><strong><?= e($a["code"]) ?></strong></td><td><?= e($a["name"]) ?></td><td><?= e($a["country"]) ?></td></tr><?php endwhile; ?></tbody></table></div>
</div></div></section><?php include __DIR__ . "/../includes/footer.php"; ?>