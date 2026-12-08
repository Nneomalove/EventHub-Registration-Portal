<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);
if (!$eventId) redirect('events.php');
$eventQuery = $pdo->prepare("SELECT id, title FROM events WHERE id=?");
$eventQuery->execute([$eventId]);
$event = $eventQuery->fetch();
if (!$event) redirect('events.php');

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $export = $pdo->prepare("SELECT full_name, email, phone, ticket_code, status, created_at FROM registrations WHERE event_id=? ORDER BY created_at DESC");
    $export->execute([$eventId]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="event-' . $eventId . '-attendees.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Full name','Email','Phone','Ticket code','Status','Registered at']);
    while ($row = $export->fetch()) fputcsv($out, $row);
    fclose($out);
    exit;
}
$pageTitle = 'Attendee list';
$search = trim($_GET['search'] ?? '');
$sql = "SELECT * FROM registrations WHERE event_id=? AND (full_name LIKE ? OR email LIKE ? OR ticket_code LIKE ?) ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$like = '%' . $search . '%';
$stmt->execute([$eventId,$like,$like,$like]);
$rows = $stmt->fetchAll();
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="page-toolbar"><div><h2><?= e($event['title']) ?></h2><p><?= count($rows) ?> matching attendee record(s).</p></div><a class="button button-dark" href="registrations.php?event_id=<?= $eventId ?>&export=csv">↓ Export CSV</a></div>
<section class="admin-panel"><form class="search-form" method="get"><input type="hidden" name="event_id" value="<?= $eventId ?>"><input name="search" value="<?= e($search) ?>" placeholder="Search attendee, email or ticket code"><button class="button button-dark">Search</button><a class="text-link" href="registrations.php?event_id=<?= $eventId ?>">Clear</a></form>
<div class="table-scroll"><table><thead><tr><th>ATTENDEE</th><th>PHONE</th><th>TICKET CODE</th><th>STATUS</th><th>REGISTERED</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><b><?= e($row['full_name']) ?></b><small class="cell-sub"><?= e($row['email']) ?></small></td><td><?= e($row['phone']) ?></td><td><code><?= e($row['ticket_code']) ?></code></td><td><span class="tag <?= $row['status']==='CONFIRMED'?'tag-live':'tag-draft' ?>"><?= e($row['status']) ?></span></td><td><?= e(date('j M Y, g:i A', strtotime($row['created_at']))) ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5">No attendee records match this search.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
