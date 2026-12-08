<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$pageTitle = 'Overview';

$totalEvents = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$publishedEvents = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE is_published=1")->fetchColumn();
$totalRegistrations = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='CONFIRMED'")->fetchColumn();
$upcomingEvents = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE is_published=1 AND event_date >= NOW()")->fetchColumn();

$recent = $pdo->query("SELECT r.full_name, r.email, r.ticket_code, r.created_at, e.title AS event_title
    FROM registrations r JOIN events e ON e.id=r.event_id
    ORDER BY r.created_at DESC LIMIT 6")->fetchAll();
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-welcome"><div><span class="eyebrow">YOUR EVENTS, IN ONE PLACE</span><h2>Let's make it happen, <?= e($_SESSION['admin_name']) ?>.</h2><p>Here is the latest activity across your event space.</p></div><a class="button button-light" href="event_form.php">＋ Create event</a></section>
<div class="metric-grid">
  <article class="metric"><span>▣</span><small>Total events</small><strong><?= $totalEvents ?></strong><em>All events created</em></article>
  <article class="metric"><span>◉</span><small>Published events</small><strong><?= $publishedEvents ?></strong><em>Visible to visitors</em></article>
  <article class="metric"><span>♙</span><small>Confirmed attendees</small><strong><?= $totalRegistrations ?></strong><em>Successful registrations</em></article>
  <article class="metric"><span>◷</span><small>Upcoming events</small><strong><?= $upcomingEvents ?></strong><em>Still to come</em></article>
</div>
<section class="admin-panel"><div class="panel-title"><div><h3>Recent registrations</h3><p>The latest people to reserve a place.</p></div><a href="events.php">Manage events ↗</a></div>
<div class="table-scroll"><table><thead><tr><th>ATTENDEE</th><th>EVENT</th><th>TICKET CODE</th><th>REGISTERED</th></tr></thead><tbody>
<?php foreach ($recent as $row): ?><tr><td><b><?= e($row['full_name']) ?></b><small class="cell-sub"><?= e($row['email']) ?></small></td><td><?= e($row['event_title']) ?></td><td><code><?= e($row['ticket_code']) ?></code></td><td><?= e(date('j M Y', strtotime($row['created_at']))) ?></td></tr><?php endforeach; ?>
<?php if (!$recent): ?><tr><td colspan="4">No registrations yet. Publish an event to get started.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
