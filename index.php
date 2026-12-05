<?php
require_once "includes/functions.php";
$pageTitle="Find your next flight";
$result=mysqli_query($conn,"SELECT code,city,country FROM airports ORDER BY city");
$airports=[]; while($a=mysqli_fetch_assoc($result)) $airports[]=$a;
include "includes/header.php";
?>
<section class="hero"><div class="container hero-grid"><div><span class="eyebrow">A better way to fly</span><h1>Your next journey starts here.</h1><p>Find the right flight, compare your options and book your seat with a simple, clear experience.</p></div><div class="hero-art"><div class="hero-plane">✈</div></div></div></section>
<section class="container search-shell"><div class="search-card"><h2 class="search-heading">Search available flights</h2>
<form action="flights.php" method="get"><div class="search-grid">
<div class="field"><label>From</label><select name="origin" required><option value="">Departure airport</option><?php foreach($airports as $a): ?><option value="<?= e($a["code"]) ?>"><?= e($a["city"]) ?> (<?= e($a["code"]) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>To</label><select name="destination" required><option value="">Destination airport</option><?php foreach($airports as $a): ?><option value="<?= e($a["code"]) ?>"><?= e($a["city"]) ?> (<?= e($a["code"]) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>Departure date</label><input type="date" name="departure_date" min="<?= date("Y-m-d") ?>" required></div>
<div class="field"><label>Passengers</label><select name="passengers"><?php for($i=1;$i<=6;$i++): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?></select></div>
<button class="btn" type="submit">Search flights</button>
</div></form></div></section>
<section class="section" id="popular"><div class="container"><div class="section-head"><div><h2>Popular destinations</h2><p>Explore routes travelers love.</p></div></div><div class="destination-grid">
<div class="destination-card"><strong>London</strong><span>United Kingdom · LHR</span></div><div class="destination-card"><strong>Dubai</strong><span>United Arab Emirates · DXB</span></div><div class="destination-card"><strong>Rome</strong><span>Italy · FCO</span></div><div class="destination-card"><strong>Istanbul</strong><span>Türkiye · IST</span></div>
</div></div></section>
<?php include "includes/footer.php"; ?>