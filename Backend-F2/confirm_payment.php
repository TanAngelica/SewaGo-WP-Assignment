<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

const BANKS = ['Maybank', 'CIMB', 'Public Bank', 'RHB', 'Touch n Go'];

function reply(int $status, string $message): void {
    http_response_code($status);
    echo json_encode(['success' => $status === 200, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, 'Use POST.');

$bank = is_string($_POST['bank'] ?? null) ? trim($_POST['bank']) : '';
if (!in_array($bank, BANKS, true))   reply(422, 'Please select a payment method.');
if (empty($_SESSION['booking_id']))  reply(401, 'No booking found. Please make a booking first.');

$pdo = null;
try {
    $pdo = db();
    $pdo->beginTransaction();
    // The booking comes from the session, not from the browser
    $stmt = $pdo->prepare('SELECT id, total, status FROM bookings WHERE id = ? FOR UPDATE');
    $stmt->execute([$_SESSION['booking_id']]);
    $booking = $stmt->fetch();
    $id = $booking['id'] ?? null;
    if (!$id) { $pdo->rollBack(); reply(404, 'Booking not found.'); }

    if ($booking['status'] === 'Confirmed') { $pdo->rollBack(); reply(409, 'This booking is already confirmed.'); }
    if ((float) $booking['total'] <= 0) { $pdo->rollBack(); reply(422, 'Invalid booking total. Please create a new booking.'); }
    $pdo->prepare("INSERT INTO payments (booking_id, method, amount, status) VALUES (?, ?, ?, 'Simulated')")->execute([$id, $bank, $booking['total']]);
    $pdo->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ?")->execute([$id]);
    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    if ($ex->getCode() === '23000') reply(409, 'This booking already has a payment method.');
    error_log($ex->getMessage());
    reply(500, 'Could not save your payment method. Please try again.');
}
reply(200, 'Booking confirmed!');
