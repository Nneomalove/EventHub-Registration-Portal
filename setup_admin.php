<?php
require_once __DIR__ . '/config/bootstrap.php';

$count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($count > 0) {
    exit('An admin account already exists. Delete setup_admin.php from your project.');
}

$name = 'EventHub Admin';
$email = 'admin@eventhub.test';
$password = 'ChangeMe123!';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hash]);

echo '<h1>Admin account created</h1>';
echo '<p>Email: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>';
echo '<p>Password: ' . htmlspecialchars($password, ENT_QUOTES, 'UTF-8') . '</p>';
echo '<p><strong>Delete setup_admin.php now, then sign in at admin/login.php.</strong></p>';
