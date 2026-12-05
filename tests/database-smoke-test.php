<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv("DB_HOST") ?: "127.0.0.1";
$user = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "root";
$database = getenv("DB_NAME") ?: "flight_booking_v2";

$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8mb4");

$expectedTables = ["users", "airlines", "airports", "flights", "bookings", "booking_passengers", "payments"];
foreach ($expectedTables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $table) . "'");
    if (mysqli_num_rows($result) !== 1) {
        throw new RuntimeException("Required table is missing: " . $table);
    }
}

$airportResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM airports");
$airportCount = (int)mysqli_fetch_assoc($airportResult)["total"];
$airlineResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM airlines");
$airlineCount = (int)mysqli_fetch_assoc($airlineResult)["total"];
$flightResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM flights");
$flightCount = (int)mysqli_fetch_assoc($flightResult)["total"];

if ($airportCount < 16 || $airlineCount < 9 || $flightCount < 20) {
    throw new RuntimeException("Sample airport, airline or flight data is incomplete.");
}

$route = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM flights f JOIN airports dep ON dep.id = f.departure_airport_id JOIN airports arr ON arr.id = f.arrival_airport_id WHERE dep.code = ? AND arr.code = ? AND DATE(f.departure_at) = ? AND f.seats_available >= ?");
$origin = "AUH";
$destination = "FCO";
$date = "2026-12-25";
$passengers = 5;
mysqli_stmt_bind_param($route, "sssi", $origin, $destination, $date, $passengers);
mysqli_stmt_execute($route);
$routeCount = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($route))["total"];
if ($routeCount < 1) {
    throw new RuntimeException("The sample AUH to FCO search for 2026-12-25 and five passengers did not return a flight.");
}

$adminResult = mysqli_query($conn, "SELECT password FROM users WHERE email = 'admin@flightbooking.com' AND role = 'admin' LIMIT 1");
$admin = mysqli_fetch_assoc($adminResult);
if (!$admin || !password_verify("Admin@123", $admin["password"])) {
    throw new RuntimeException("The demo admin credentials do not match the stored password hash.");
}

echo "Database smoke test passed. Airports: {$airportCount}, airlines: {$airlineCount}, flights: {$flightCount}, AUH-FCO matches: {$routeCount}." . PHP_EOL;
mysqli_close($conn);
?>