<?php
require __DIR__ . '/config.php';

// 5. Retrieve the booking. The ID stays in the session so others cannot view it.
if (empty($_SESSION['booking_id'])) {
    header('Location: index.php');
    exit;
}
$stmt = db()->prepare('SELECT CONCAT("SG-", LPAD(b.id, 6, "0")) AS booking_id, b.full_name AS customer_name, b.email, b.phone,
        v.model AS vehicle_model, v.type AS vehicle_type, b.start_date, b.end_date, b.location, b.total, b.status, DATEDIFF(b.end_date, b.start_date) AS rental_days
    FROM bookings b JOIN vehicles v ON v.id = b.vehicle_id
    WHERE b.id = ?');
$stmt->execute([$_SESSION['booking_id']]);
$b = $stmt->fetch();
if (!$b) {
    header('Location: index.php');
    exit;
}


$b['daily_price'] = 'RM ' . number_format((float) $b['total'] / max(1, (int) $b['rental_days']), 2);
$b['total_payment'] = 'RM ' . number_format((float) $b['total'], 2);
$b['rental_days'] = $b['rental_days'] . ' day(s)';
$rows = [
    'Booking ID:'    => 'booking_id',
    'Full Name:'     => 'customer_name',
    'Email Address:' => 'email',
    'Phone Number:'  => 'phone',
    'Vehicle Model:' => 'vehicle_model',
    'Vehicle Type:'  => 'vehicle_type',
    'Start Date:'    => 'start_date',
    'End Date:'      => 'end_date',
    'Location:'      => 'location',
    'Daily Rental Price:' => 'daily_price',
    'Rental Duration:' => 'rental_days',
    'Total Payment:' => 'total_payment',
    'Booking Status:' => 'status',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Booking Summary | SewaGo</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <main class="summary">
    <h1>Booking Summary</h1>
    <?php foreach ($rows as $label => $key): ?>
      <div class="row">
        <label for="<?= e(rtrim($label, ':')) ?>"><?= $label ?></label>
        <input id="<?= e(rtrim($label, ':')) ?>" value="<?= e($b[$key]) ?>" readonly>
      </div>
    <?php endforeach; ?>
    <p>Thank you for choosing SewaGo! We are thrilled to have you as our valued customer. Your booking has been saved. Please select a payment method to confirm your booking. This is a payment simulation; no money will be charged.</p>

    <?php if ($b['status'] !== 'Confirmed'): ?>
    <h1 class="pay-title">Payment Method</h1>
    <div class="bank">
      <p>Banking Details:</p>
      <label><input type="radio" name="bank" value="Maybank"> Maybank</label>
      <label><input type="radio" name="bank" value="CIMB"> CIMB</label>
      <label><input type="radio" name="bank" value="Public Bank"> Public Bank</label>
      <label><input type="radio" name="bank" value="RHB"> RHB</label>
      <label><input type="radio" name="bank" value="Touch n Go"> Touch n Go</label>
    </div>
    <button type="button">Proceed to Payment</button>
    <?php else: ?><p>Booking confirmed. Payment simulated.</p><?php endif; ?>
  </main>
  <script src="payment-confirm.js"></script>
</body>
</html>
