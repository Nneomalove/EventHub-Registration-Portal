<?php
require_once __DIR__ . '/config/bootstrap.php';
$pageTitle = 'Discover events';
$stmt = $pdo->query("SELECT e.*,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = 'CONFIRMED') AS registered
    FROM events e WHERE e.is_published = 1 ORDER BY e.event_date ASC");
$events = $stmt->fetchAll();
require __DIR__ . '/includes/public_header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">FIND YOUR NEXT EXPERIENCE</span>
    <h1>Good things happen<br><em>when we gather.</em></h1>
    <p>Discover useful workshops, community meetups and experiences worth showing up for.</p>
    <a class="button button-light" href="#events">Explore events <span>↓</span></a>
  </div>
  <div class="hero-art"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="hero-card"><span>YOUR NEXT<br>CHAPTER</span><b>STARTS HERE.</b><small>MEET · LEARN · CONNECT</small></div><span class="spark spark-one">✳</span><span class="spark spark-two">✦</span></div>
</section>
<section class="events-section" id="events">
  <div class="section-intro"><div><span class="eyebrow">THE EVENT CALENDAR</span><h2>Find your people.</h2><p>Explore what's coming up and reserve your place.</p></div><span class="event-count"><?= count($events) ?> EVENTS</span></div>
  <div class="event-grid">
  <?php if (!$events): ?>
    <div class="empty-state">No public events yet. Please check back soon.</div>
  <?php endif; ?>
  <?php foreach ($events as $index => $event): ?>
    <?php $spots = max(0, (int)$event['capacity'] - (int)$event['registered']); ?>
    <article class="event-card">
      <div class="event-art art-<?= $index % 3 ?>"><span class="art-index">0<?= $index + 1 ?></span><span class="art-symbol"><?= ['✳','◈','✦'][$index % 3] ?></span><small>EVENTHUB COMMUNITY</small></div>
      <div class="event-content">
        <div class="event-meta"><span><?= e(date('D, j M Y', strtotime($event['event_date']))) ?></span><span><?= e(date('g:i A', strtotime($event['event_date']))) ?></span></div>
        <h3><?= e($event['title']) ?></h3><p><?= e(mb_strimwidth($event['description'], 0, 115, '…')) ?></p>
        <div class="event-bottom"><span>⌖ <?= e($event['venue']) ?></span><a href="event.php?slug=<?= urlencode($event['slug']) ?>">View event ↗</a></div>
        <div class="spots"><?= $spots ?> places remaining</div>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<footer class="public-footer"><a class="logo" href="index.php"><span class="logo-mark">E</span> eventhub</a><span>Bring people together. Make things happen.</span><span>© <?= date('Y') ?> EventHub</span></footer>
</body></html>
