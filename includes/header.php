<?php
require_once __DIR__ . "/functions.php";
$basePrefix=$basePrefix ?? "";
$pageTitle=$pageTitle ?? "Flight Booking";
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | SkyWay</title>
<link rel="stylesheet" href="<?= e($basePrefix) ?>assets/css/style.css">
</head><body>
<header class="site-header"><div class="container nav-wrap">
<a class="brand" href="<?= e($basePrefix) ?>index.php"><span class="brand-mark">✈</span> SkyWay</a>
<nav class="main-nav">
<a href="<?= e($basePrefix) ?>index.php">Home</a>
<?php if (logged_in()): ?>
<a href="<?= e($basePrefix) ?>my-bookings.php">My bookings</a>
<?php if (admin_user()): ?><a href="<?= e($basePrefix) ?>admin/dashboard.php">Admin</a><?php endif; ?>
<span class="nav-user">Hi, <?= e($_SESSION["user_name"] ?? "Traveler") ?></span>
<a class="nav-login" href="<?= e($basePrefix) ?>account.php?action=logout">Logout</a>
<?php else: ?>
<a href="<?= e($basePrefix) ?>account.php?action=login">Log in</a>
<a class="nav-cta" href="<?= e($basePrefix) ?>account.php?action=register">Create account</a>
<?php endif; ?>
</nav></div></header><main>
<?php $flash=get_flash(); if ($flash): ?>
<div class="container flash-wrap"><div class="alert alert-<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div></div>
<?php endif; ?>