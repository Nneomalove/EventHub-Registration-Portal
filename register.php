<?php
require_once __DIR__ . '/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$name = trim($_POST['full_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');

if (!$eventId || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
    flash('error', 'Please complete all fields with a valid email address.');
    redirect('index.php');
}
try {
    $pdo->beginTransaction();
    $eventQuery = $pdo->prepare("SELECT id, capacity FROM events WHERE id=? AND is_published=1 FOR UPDATE");
    $eventQuery->execute([$eventId]);
    $event = $eventQuery->fetch();
    if (!$event) throw new RuntimeException('This event is no longer available.');
    $countQuery = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=? AND status='CONFIRMED'");
    $countQuery->execute([$eventId]);
    if ((int)$countQuery->fetchColumn() >= (int)$event['capacity']) {
        throw new RuntimeException('Sorry, this event is fully booked.');
    }
    $insert = $pdo->prepare("INSERT INTO registrations (event_id, full_name, email, phone, ticket_code) VALUES (?, ?, ?, ?, ?)");
    $code = ticket_code();
    $insert->execute([$eventId, $name, $email, $phone, $code]);
    $pdo->commit();
    $_SESSION['ticket_code'] = $code;
    redirect('success.php');
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($exception->getCode() === '23000') {
        flash('error', 'This email address is already registered for this event.');
        redirect('event.php?slug=' . urlencode($_POST['event_slug'] ?? ''));
    }
    flash('error', 'Registration could not be completed. Please try again.');
    redirect('index.php');
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', $exception->getMessage());
    redirect('index.php');
}
