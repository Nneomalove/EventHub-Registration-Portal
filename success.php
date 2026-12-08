<?php
require_once __DIR__ . '/config/bootstrap.php';
$code = $_SESSION['ticket_code'] ?? null;
unset($_SESSION['ticket_code']);
if (!$code) redirect('index.php');
$pageTitle = 'Registration confirmed';
require __DIR__ . '/includes/public_header.php';
?>
<section class="success-wrap"><div class="success-icon">✓</div><span class="eyebrow">YOU'RE ON THE LIST</span><h1>Your place is<br><em>reserved.</em></h1><p>Keep this ticket code. The event organiser can use it to verify your registration.</p><div class="ticket-code"><small>YOUR TICKET CODE</small><strong><?= e($code) ?></strong></div><button class="button button-dark" onclick="window.print()">Print confirmation ↗</button><p><a href="index.php">Explore more events</a></p></section>
</body></html>
