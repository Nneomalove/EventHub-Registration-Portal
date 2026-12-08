<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | EventHub Admin</title>
  <link rel="stylesheet" href="../assets/styles.css">
</head>
<body class="admin-body">
<aside class="admin-sidebar">
  <a class="logo admin-logo" href="dashboard.php"><span class="logo-mark">E</span> eventhub</a>
  <p class="side-label">MANAGEMENT</p>
  <a href="dashboard.php">▦ &nbsp; Overview</a>
  <a href="events.php">▣ &nbsp; Events</a>
  <div class="side-user"><span class="avatar">AD</span><div><b><?= e($_SESSION['admin_name'] ?? 'Admin') ?></b><small>Organiser</small></div></div>
  <a class="logout-link" href="logout.php">↪ &nbsp; Sign out</a>
</aside>
<main class="admin-main">
  <header class="admin-top"><div><small>EVENTHUB / MANAGEMENT</small><h1><?= e($pageTitle) ?></h1></div><span class="admin-pill">● Admin workspace</span></header>
  <?php if ($flashMessage): ?>
    <div class="flash <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
  <?php endif; ?>
