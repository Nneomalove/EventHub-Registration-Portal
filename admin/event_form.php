<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = ['title'=>'','description'=>'','venue'=>'','event_date'=>'','capacity'=>100,'is_published'=>0];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) { flash('error', 'Event not found.'); redirect('events.php'); }
    $event = $found;
}
$pageTitle = $id ? 'Edit event' : 'Create event';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $date = trim($_POST['event_date'] ?? '');
    $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
    $published = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '' || $description === '' || $venue === '' || $date === '' || !$capacity || $capacity < 1) {
        $error = 'Complete every field and enter a capacity of at least 1.';
    } elseif (strtotime($date) === false) {
        $error = 'Enter a valid event date and time.';
    } else {
        $dateForDb = date('Y-m-d H:i:s', strtotime($date));
        if ($id) {
            $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, venue=?, event_date=?, capacity=?, is_published=? WHERE id=?");
            $stmt->execute([$title,$description,$venue,$dateForDb,$capacity,$published,$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO events (title, slug, description, venue, event_date, capacity, is_published) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, make_slug($title), $description, $venue, $dateForDb, $capacity, $published]);
        }
        flash('success', $id ? 'Event updated.' : 'Event created.');
        redirect('events.php');
    }
    $event = array_merge($event, ['title'=>$title,'description'=>$description,'venue'=>$venue,'event_date'=>$date,'capacity'=>$capacity ?: 1,'is_published'=>$published]);
}
$inputDate = $event['event_date'] ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="page-toolbar"><div><h2><?= $id ? 'Update event details' : 'Add a new experience' ?></h2><p>Give visitors the information they need to join.</p></div><a class="text-link" href="events.php">← Back to events</a></div>
<section class="admin-panel form-panel">
<?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Event title<input name="title" required maxlength="160" value="<?= e($event['title']) ?>" placeholder="e.g. Product Design Meetup"></label>
<label>Event description<textarea name="description" required rows="5" placeholder="What will attendees experience?"><?= e($event['description']) ?></textarea></label>
<div class="two-fields"><label>Venue<input name="venue" required maxlength="190" value="<?= e($event['venue']) ?>" placeholder="Venue and city"></label><label>Date and time<input type="datetime-local" name="event_date" required value="<?= e($inputDate) ?>"></label></div>
<div class="two-fields"><label>Attendee capacity<input type="number" min="1" name="capacity" required value="<?= (int)$event['capacity'] ?>"></label><label class="check-label"><input type="checkbox" name="is_published" <?= $event['is_published'] ? 'checked' : '' ?>> Publish this event immediately</label></div>
<div class="form-actions"><a class="button button-muted" href="events.php">Cancel</a><button class="button button-dark">Save event ↗</button></div>
</form></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
