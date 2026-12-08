<?php
$pageTitle = $pageTitle ?? 'EventHub';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | EventHub</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="public-body">
<header class="public-nav">
  <a class="logo" href="index.php"><span class="logo-mark">E</span> eventhub</a>
  <nav><a href="index.php">Explore events</a><a class="nav-admin" href="admin/login.php">Organiser login ↗</a></nav>
</header>
