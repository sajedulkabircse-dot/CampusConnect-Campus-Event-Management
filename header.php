<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'CampusConnect') ?></title>
<link rel="stylesheet" href="<?= e($asset_prefix ?? '') ?>assets/style.css">
</head>
<body>
<header class="topbar"><div class="container nav">
<a class="brand" href="<?= e($home_prefix ?? '') ?>index.php">Campus<span>Connect</span></a>
<nav><a href="<?= e($home_prefix ?? '') ?>index.php">Events</a><a href="<?= e($home_prefix ?? '') ?>cancel.php">Cancel Registration</a>
<?php if (is_admin()): ?><a href="<?= e($home_prefix ?? '') ?>admin/index.php">Dashboard</a><a href="<?= e($home_prefix ?? '') ?>admin/logout.php">Logout</a>
<?php else: ?><a href="<?= e($home_prefix ?? '') ?>admin/login.php">Admin</a><?php endif; ?></nav>
</div></header><main class="container">
<?php show_flash(); ?>
