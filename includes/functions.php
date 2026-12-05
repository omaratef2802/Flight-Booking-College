<?php
require_once __DIR__ . "/../config/db.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function logged_in() {
    return isset($_SESSION["user_id"]);
}

function admin_user() {
    return ($_SESSION["user_role"] ?? "") === "admin";
}

function set_flash($message, $type = "success") {
    $_SESSION["flash"] = ["message" => $message, "type" => $type];
}

function get_flash() {
    if (!isset($_SESSION["flash"])) return null;
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $flash;
}

function csrf_token() {
    if (empty($_SESSION["csrf_token"])) $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf_token"];
}

function verify_csrf() {
    $token = $_POST["csrf_token"] ?? "";
    if (!$token || !hash_equals($_SESSION["csrf_token"] ?? "", $token)) {
        http_response_code(403);
        exit("Invalid request token. Please return and try again.");
    }
}

function money($amount) {
    return "EGP " . number_format((float)$amount, 2);
}

function user_id() {
    return (int)($_SESSION["user_id"] ?? 0);
}

function new_reference() {
    return "SW" . strtoupper(bin2hex(random_bytes(4)));
}

function require_login() {
    if (!logged_in()) {
        set_flash("Please log in to continue.", "warning");
        redirect("account.php?action=login");
    }
}

function require_admin() {
    if (!admin_user()) {
        set_flash("Admin access is required.", "warning");
        redirect("../account.php?action=login");
    }
}

/*
 * Fetch rows from a prepared statement.
 * The fallback supports PHP builds that do not include mysqlnd/get_result().
 */
function stmt_rows($stmt) {
    if (function_exists("mysqli_stmt_get_result")) {
        $result = mysqli_stmt_get_result($stmt);
        if (!$result) return [];
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
        mysqli_free_result($result);
        return $rows;
    }

    $metadata = mysqli_stmt_result_metadata($stmt);
    if (!$metadata) return [];

    $fields = $metadata->fetch_fields();
    $row = [];
    $bindArguments = [$stmt];

    foreach ($fields as $field) {
        $row[$field->name] = null;
        $bindArguments[] = &$row[$field->name];
    }

    call_user_func_array("mysqli_stmt_bind_result", $bindArguments);
    $rows = [];

    while (mysqli_stmt_fetch($stmt)) {
        $copy = [];
        foreach ($row as $key => $value) $copy[$key] = $value;
        $rows[] = $copy;
    }

    $metadata->free();
    return $rows;
}

function stmt_row($stmt) {
    $rows = stmt_rows($stmt);
    return $rows[0] ?? null;
}

$requiredTables = ["users", "airlines", "airports", "flights", "bookings", "booking_passengers", "payments"];
$missingTables = [];

foreach ($requiredTables as $tableName) {
    $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $tableName) . "'");
    if (!$tableCheck || mysqli_num_rows($tableCheck) === 0) $missingTables[] = $tableName;
}

if ($missingTables) {
    http_response_code(503);
    require __DIR__ . "/setup-required.php";
    exit;
}
?>