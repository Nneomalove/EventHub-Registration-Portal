<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$pageTitle = 'Events';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'toggle') {
        $stmt = $pdo->prepare("UPDATE events SET is_published = 1 - is_published WHERE id=?");
        $stmt->execute([$id]);
        flash('success', 'Event visibility updated.');
    } elseif ($id && $action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id=?");
        $stmt->execute([$id]);
        flash('success', 'Event and its registrations were deleted.');
    }
    redirect('events.php');
}

$events = $pdo->query("SELECT e.*,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status='CONFIRMED') AS registered
    FROM events e ORDER BY e.event_date DESC")->fetchAll();
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="page-toolbar"><div><h2>All events</h2><p>Create experiences and keep track of registrations.</p></div><a class="button button-dark" href="event_form.php">＋ Create event</a></div>
<section class="admin-panel"><div class="table-scroll"><table><thead><tr><th>EVENT</th><th>DATE</th><th>ATTENDEES</th><th>VISIBILITY</th><th>MANAGE</th></tr></thead><tbody>
<?php foreach ($events as $event): ?><tr>
<td><b><?= e($event['title']) ?></b><small class="cell-sub"><?= e($event['venue']) ?></small></td>
<td><?= e(date('j M Y, g:i A', strtotime($event['event_date']))) ?></td>
<td><?= (int)$event['registered'] ?> / <?= (int)$event['capacity'] ?></td>
<td><span class="tag <?= $event['is_published'] ? 'tag-live' : 'tag-draft' ?>"><?= $event['is_published'] ? 'Published' : 'Draft' ?></span></td>
<td class="action-cell"><a href="event_form.php?id=<?= (int)$event['id'] ?>">Edit</a><a href="registrations.php?event_id=<?= (int)$event['id'] ?>">Attendees</a>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><input type="hidden" name="action" value="toggle"><button><?= $event['is_published'] ? 'Unpublish' : 'Publish' ?></button></form>
<form method="post" data-confirm="Delete this event and all its registrations?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><input type="hidden" name="action" value="delete"><button class="danger-link">Delete</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$events): ?><tr><td colspan="5">No events yet. Create your first event.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
