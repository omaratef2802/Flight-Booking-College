<?php
require_once __DIR__ . "/functions.php";
$basePrefix = $basePrefix ?? "";
$pageTitle = $pageTitle ?? "Flight Booking";
$theme = $_COOKIE["skyway_theme"] ?? ($_SESSION["theme"] ?? "light");
if (!in_array($theme, ["light", "dark"], true)) $theme = "light";
$currentPath = $_SERVER["REQUEST_URI"] ?? ($basePrefix . "index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="<?= $theme === "dark" ? "#0b1424" : "#f5f7fc" ?>">
<title><?= e($pageTitle) ?> | SkyWay</title>
<link rel="preconnect" href="https://images.unsplash.com">
<link rel="stylesheet" href="<?= e($basePrefix) ?>assets/css/style.css">
</head>
<body class="theme-<?= e($theme) ?>">
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e($basePrefix) ?>index.php"><span class="brand-mark">✈</span><span>SkyWay</span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="<?= e($basePrefix) ?>index.php">Home</a>
            <a href="<?= e($basePrefix) ?>about.php">About</a>
            <a href="<?= e($basePrefix) ?>contact.php">Contact</a>
            <?php if (logged_in()): ?>
                <a href="<?= e($basePrefix) ?>my-bookings.php">My bookings</a>
                <?php if (admin_user()): ?><a href="<?= e($basePrefix) ?>admin/dashboard.php">Admin</a><?php endif; ?>
                <span class="nav-user">Hi, <?= e($_SESSION["user_name"] ?? "Traveler") ?></span>
                <a class="nav-login" href="<?= e($basePrefix) ?>account.php?action=logout">Log out</a>
            <?php else: ?>
                <a href="<?= e($basePrefix) ?>account.php?action=login">Log in</a>
                <a class="nav-cta" href="<?= e($basePrefix) ?>account.php?action=register">Create account</a>
            <?php endif; ?>
            <form class="theme-form" method="post" action="<?= e($basePrefix) ?>theme.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($currentPath) ?>">
                <input type="hidden" name="theme" value="<?= $theme === "dark" ? "light" : "dark" ?>">
                <button class="theme-toggle" type="submit" aria-label="Switch to <?= $theme === "dark" ? "light" : "dark" ?> mode"><?= $theme === "dark" ? "☀ Light" : "☾ Dark" ?></button>
            </form>
        </nav>
    </div>
</header>
<main>
<?php $flash = get_flash(); if ($flash): ?>
<div class="container flash-wrap"><div class="alert alert-<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div></div>
<?php endif; ?>
