<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (is_admin()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM admins WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('dashboard.php');
    }
    $error = 'Email or password is incorrect.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Organiser login | EventHub</title><link rel="stylesheet" href="../assets/styles.css"></head>
<body class="login-body"><div class="login-side"><a class="logo admin-logo" href="../index.php"><span class="logo-mark">E</span> eventhub</a><div><span class="eyebrow">THE PEOPLE BEHIND THE MOMENTS</span><h1>Make every<br><em>gathering count.</em></h1><p>Your events, registrations and attendee details, all in one place.</p></div><small>EVENTHUB ORGANISER PORTAL</small></div>
<main class="login-main"><form class="login-card" method="post"><span class="eyebrow">WELCOME BACK</span><h2>Organiser sign in</h2><p>Sign in to manage your events.</p><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required autocomplete="username" placeholder="admin@example.com"></label><label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></label><button class="button button-dark" type="submit">Sign in ↗</button><a href="../index.php" class="back-home">← Return to public events</a></form></main></body></html>
