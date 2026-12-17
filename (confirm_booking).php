<?php
   require '(send_mail).php';

   $connection = mysqli_connect('localhost', 'root', '', 'book_db');
   if (!$connection) {
      die('Connection failed: ' . mysqli_connect_error());
   }

   $currencySymbol = '$';
   $multiplyByGuests = true; 
   $defaultPrice = 119.08;
   $packagePrices = [
      'Qiddiya City' => 121.00,
      'Red Sea' => 36.00,
      'Mecca & Medina' => 124.00,
      'Al Ula' => 36.00,
      'Diriyah' => 36.00,
      'Riyadh' => 36.00,
      'Al Ahsa' => 36.00,
      'King Abdullah Economic City & Jeddah' => 900.00,
      'Riyadh (Arabian Desert)' => 36.00,
      'Medina' => 36.00,
      'Abha' => 16.00,
      'Taif' => 16.00,
   ];

   $allowedMethods = [
      'Apple Pay',
      'Mada',
      'Visa/Mastercard',
      'STC Pay',
      'Tabby',
      'Tamara',
   ];

   $token = trim($_GET['token'] ?? $_POST['token'] ?? '');
   $booking = null;
   $errorMsg = '';
   $paymentSuccess = false;
   $paidAmountFormatted = '';
   $paidMethod = '';

   function computeBookingAmount(array $bookingRow, array $prices, float $fallback, bool $perGuest): float {
      $loc = $bookingRow['location'] ?? '';
      $unit = $prices[$loc] ?? $fallback;
      $guests = max(1, (int)($bookingRow['guests'] ?? 1));
      return $perGuest ? ($unit * $guests) : $unit;
   }

   if ($token === '') {
      $errorMsg = 'No confirmation token provided.';
   } else {
      $safeToken = mysqli_real_escape_string($connection, $token);
      $query = mysqli_query($connection, "SELECT * FROM book_form WHERE token = '$safeToken' LIMIT 1");

      if (!$query || mysqli_num_rows($query) === 0) {
         $errorMsg = 'Invalid or expired confirmation link.';
      } else {
         $booking = mysqli_fetch_assoc($query);
         $amount = computeBookingAmount($booking, $packagePrices, $defaultPrice, $multiplyByGuests);
         $paidAmountFormatted = $currencySymbol . number_format($amount, 2);

         if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_now'])) {
            $chosenMethod = trim($_POST['payment_method'] ?? '');
            if (!in_array($chosenMethod, $allowedMethods, true)) {
               $errorMsg = 'Please select a valid payment method.';
            } else {
               $paidMethod = $chosenMethod;
               $bookingId = (int)$booking['id'];

               if (strtolower($booking['status'] ?? '') !== 'confirmed') {
                  mysqli_query($connection, "UPDATE book_form SET status = 'Confirmed' WHERE id = $bookingId");
                  $booking['status'] = 'Confirmed';
               }

               $departureAirportDisplay = htmlspecialchars($booking['departure_airport'] ?? 'Not specified');

               $subject = "Payment & Booking Confirmed - Aban's Saudi Odyssey";
               $body = "
                  <div style='font-family:Poppins,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #222;padding:24px;'>
                     <h2 style='color:#8e44ad;'>Payment Completed, " . htmlspecialchars($booking['name']) . "!</h2>
                     <p>Your booking for <strong>Aban’s Saudi Odyssey</strong> is now <strong>Confirmed</strong>.</p>
                     <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Destination</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . htmlspecialchars($booking['location']) . "</td></tr>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Payment Method</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . htmlspecialchars($paidMethod) . " (Simulated)</td></tr>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Amount Paid</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . htmlspecialchars($paidAmountFormatted) . "</td></tr>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Airline</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . htmlspecialchars($booking['airline']) . "</td></tr>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Departure Airport</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . $departureAirportDisplay . "</td></tr>
                        <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Dates</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . htmlspecialchars($booking['arrivals']) . " to " . htmlspecialchars($booking['leaving']) . "</td></tr>
                     </table>
                  </div>
               ";

               $mailErr = '';
               sendOdysseyEmail($booking['email'], $booking['name'], $subject, $body, $mailErr);
               $paymentSuccess = true;
            }
         }
      }
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Confirm &amp; Pay - Aban’s Saudi Odyssey</title>
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
      body { font-family: 'Poppins', sans-serif; background: #eee; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
      .card { background: #fff; padding: 32px; border: 1px solid #222; max-width: 540px; width: 100%; box-shadow: 0 5px 15px rgba(0,0,0,.1); }
      h1 { color: #222; text-transform: uppercase; margin: 0 0 16px; font-size: 24px; text-align: center; }
      .summary { background: #f8f8f8; border: 1px solid #ddd; padding: 14px 16px; margin-bottom: 18px; font-size: 14px; line-height: 1.7; }
      .total-box { font-size: 18px; font-weight: 600; color: #8e44ad; margin-top: 8px; }
      .methods { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 12px 0 20px; }
      .method-option { display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid #222; background: #fff; cursor: pointer; font-size: 14px; }
      .btn { width: 100%; padding: 13px 24px; background: #222; color: #fff; border: none; font-size: 15px; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
      .btn:hover { background: #8e44ad; }
      .paid-banner { background: #e8f5e9; border: 1px solid #2e7d32; color: #1b5e20; padding: 16px; margin-bottom: 18px; text-align: center; }
      .paid-banner .amt { font-size: 24px; font-weight: 600; margin: 6px 0; }
      .err { background: #ffebee; border: 1px solid #c62828; color: #b71c1c; padding: 12px; margin-bottom: 14px; font-size: 14px; }
      .home-link { display: block; margin-top: 16px; text-align: center; }
   </style>
</head>
<body>
   <div class="card">
      <h1>Booking Checkout</h1>

      <?php if ($errorMsg !== ''): ?>
         <div class="err"><?= htmlspecialchars($errorMsg) ?></div>
      <?php elseif ($paymentSuccess && $booking): ?>
         <div class="paid-banner">
            <div><strong>Payment Completed</strong></div>
            <div class="amt">Paid: <?= htmlspecialchars($paidAmountFormatted) ?></div>
            <div>Method: <strong><?= htmlspecialchars($paidMethod) ?></strong></div>
            <div>Status: <strong>Confirmed</strong></div>
         </div>
         <p style="font-size:14px;color:#555;text-align:center;">
            Thank you, <strong><?= htmlspecialchars($booking['name']) ?></strong>! Your booking for <strong><?= htmlspecialchars($booking['location']) ?></strong> (departing from <strong><?= htmlspecialchars($booking['departure_airport'] ?? 'Not specified') ?></strong>) is now confirmed.
         </p>
         <script>
            function playPaymentSound() {
               try {
                  const AudioCtx = window.AudioContext || window.webkitAudioContext;
                  const ctx = new AudioCtx();
                  const notes = [523.25, 659.25, 783.99];
                  notes.forEach((freq, idx) => {
                     const osc = ctx.createOscillator();
                     const gain = ctx.createGain();
                     osc.type = 'sine';
                     osc.frequency.value = freq;
                     const start = ctx.currentTime + idx * 0.12;
                     gain.gain.setValueAtTime(0.15, start);
                     gain.gain.exponentialRampToValueAtTime(0.001, start + 0.25);
                     osc.connect(gain);
                     gain.connect(ctx.destination);
                     osc.start(start);
                     osc.stop(start + 0.26);
                  });
               } catch (_) {}
            }
            window.addEventListener('DOMContentLoaded', playPaymentSound);
            document.addEventListener('click', playPaymentSound, { once: true });
         </script>
      <?php elseif ($booking): ?>
         <div class="summary">
            <div><strong>Traveller:</strong> <?= htmlspecialchars($booking['name']) ?></div>
            <div><strong>Destination:</strong> <?= htmlspecialchars($booking['location']) ?></div>
            <div><strong>Guests:</strong> <?= htmlspecialchars($booking['guests']) ?></div>
            <div><strong>Airline:</strong> <?= htmlspecialchars($booking['airline']) ?></div>
            <div><strong>Departure Airport:</strong> <?= htmlspecialchars($booking['departure_airport'] ?? 'Not specified') ?></div>
            <div><strong>Dates:</strong> <?= htmlspecialchars($booking['arrivals']) ?> &rarr; <?= htmlspecialchars($booking['leaving']) ?></div>
            <div><strong>Current Status:</strong> <?= htmlspecialchars($booking['status'] ?? 'Pending') ?></div>
            <div class="total-box">Total Amount: <?= htmlspecialchars($paidAmountFormatted) ?></div>
         </div>

         <form method="post">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <div style="font-size:14px;font-weight:500;">Choose Simulated Payment Method:</div>
            <div class="methods">
               <?php foreach ($allowedMethods as $i => $m): ?>
                  <label class="method-option">
                     <input type="radio" name="payment_method" value="<?= htmlspecialchars($m) ?>" <?= $i === 0 ? 'checked' : '' ?> required>
                     <span><?= htmlspecialchars($m) ?></span>
                  </label>
               <?php endforeach; ?>
            </div>
            <button type="submit" name="pay_now" class="btn">
               Pay <?= htmlspecialchars($paidAmountFormatted) ?> &amp; Confirm Booking
            </button>
         </form>
      <?php endif; ?>

      <div class="home-link">
         <a href="home.php" class="btn" style="width:auto;padding:10px 24px;">Return to Home</a>
      </div>
   </div>
</body>
</html>