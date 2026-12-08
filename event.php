<?php
require_once __DIR__ . '/config/bootstrap.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = $pdo->prepare("SELECT e.*,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status='CONFIRMED') AS registered
    FROM events e WHERE e.slug=? AND e.is_published=1 LIMIT 1");
$stmt->execute([$slug]);
$event = $stmt->fetch();
if (!$event) { http_response_code(404); exit('Event not found. <a href="index.php">Return to events</a>'); }
$spots = max(0, (int)$event['capacity'] - (int)$event['registered']);
$pageTitle = $event['title'];
require __DIR__ . '/includes/public_header.php';
?>
<section class="detail-wrap">
  <a class="back-link" href="index.php">← Back to all events</a>
  <div class="detail-hero"><span class="eyebrow">FEATURED EXPERIENCE</span><div class="detail-decoration">✳</div><h1><?= e($event['title']) ?></h1><p><?= e($event['venue']) ?></p></div>
  <div class="detail-columns">
    <article class="detail-description"><span class="eyebrow">ABOUT THIS EVENT</span><h2>Make room for something new.</h2><p><?= nl2br(e($event['description'])) ?></p><div class="detail-facts"><div><small>DATE</small><b><?= e(date('l, j F Y', strtotime($event['event_date']))) ?></b></div><div><small>TIME</small><b><?= e(date('g:i A', strtotime($event['event_date']))) ?></b></div><div><small>LOCATION</small><b><?= e($event['venue']) ?></b></div><div><small>AVAILABILITY</small><b><?= $spots ?> places left</b></div></div></article>
    <aside class="register-card"><span class="eyebrow">SAVE YOUR PLACE</span><h3>Join the experience.</h3><p>Complete the form to reserve your spot. Your ticket code will appear after registration.</p>
      <?php if ($spots <= 0): ?><div class="notice error">This event is fully booked.</div><?php else: ?>
      <form action="register.php" method="post" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>">
        <label>Full name<input name="full_name" required maxlength="120" placeholder="Your full name"></label>
        <label>Email address<input type="email" name="email" required maxlength="190" placeholder="you@example.com"></label>
        <label>Phone number<input name="phone" required maxlength="30" placeholder="080..."></label>
        <button class="button button-dark" type="submit">Reserve my place ↗</button>
      </form><?php endif; ?>
    </aside>
  </div>
</section>
<footer class="public-footer"><a class="logo" href="index.php"><span class="logo-mark">E</span> eventhub</a><span>© <?= date('Y') ?> EventHub</span></footer>
</body></html>
