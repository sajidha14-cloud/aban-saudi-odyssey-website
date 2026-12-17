<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/(send_mail).php';

$statusMessage = '';
$isSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
   $connection = get_db_connection();

   if (!$connection) {
      $statusMessage = 'Database connection is currently unavailable. Please try again shortly.';
   } else {
      $name              = trim($_POST['name'] ?? '');
      $email             = trim($_POST['email'] ?? '');
      $phone             = trim($_POST['phone'] ?? '');
      $address           = trim($_POST['address'] ?? '');
      $location          = trim($_POST['location'] ?? '');
      $guests            = max(1, (int) ($_POST['guests'] ?? 1));
      $airline           = trim($_POST['airline'] ?? '');
      $departure_airport = trim($_POST['departure_airport'] ?? '');
      $arrivals          = trim($_POST['arrivals'] ?? '');
      $leaving           = trim($_POST['leaving'] ?? '');

      $token = bin2hex(random_bytes(16));

      try {
         $stmt = $connection->prepare(
            'INSERT INTO book_form (name, email, phone, address, location, guests, airline, departure_airport, arrivals, leaving, status, token)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
         );
         $status = 'Pending';
         $stmt->bind_param(
            'sssssissssss',
            $name,
            $email,
            $phone,
            $address,
            $location,
            $guests,
            $airline,
            $departure_airport,
            $arrivals,
            $leaving,
            $status,
            $token
         );
         $stmt->execute();
         $stmt->close();

         $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
         $host = $_SERVER['HTTP_HOST'] ?? 'aban-saudi-odyssey-website.onrender.com';
         $confirmLink = $scheme . '://' . $host . '/(confirm_booking).php?token=' . urlencode($token);

         $subject = "Confirm Your Booking - Aban's Saudi Odyssey";
         $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
         $safeLocation = htmlspecialchars($location, ENT_QUOTES, 'UTF-8');
         $safeAirline = htmlspecialchars($airline, ENT_QUOTES, 'UTF-8');
         $safeAirport = htmlspecialchars($departure_airport, ENT_QUOTES, 'UTF-8');
         $safeArrivals = htmlspecialchars($arrivals, ENT_QUOTES, 'UTF-8');
         $safeLeaving = htmlspecialchars($leaving, ENT_QUOTES, 'UTF-8');

         $body = "
            <div style='font-family:Poppins,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #222;padding:24px;'>
               <h2 style='color:#8e44ad;'>Assalamu Alaikum {$safeName},</h2>
               <p>Thank you for choosing <strong>Aban’s Saudi Odyssey</strong>! We received a booking request for <strong>{$safeLocation}</strong>.</p>
               <p><strong>Airline:</strong> {$safeAirline}<br>
               <strong>Departure Airport:</strong> {$safeAirport}<br>
               <strong>Arrival Date:</strong> {$safeArrivals}<br>
               <strong>Leaving Date:</strong> {$safeLeaving}</p>
               <p>Please click the button below to confirm that you booked through our website:</p>
               <p style='margin:24px 0;'>
                  <a href='{$confirmLink}' style='background:#8e44ad;color:#fff;padding:12px 24px;text-decoration:none;font-weight:bold;'>
                     Confirm My Booking
                  </a>
               </p>
               <p style='color:#777;font-size:13px;'>If you did not make this request, please ignore this email.</p>
            </div>
         ";

         sendOdysseyEmail($email, $name, $subject, $body);
         $isSuccess = true;
         $statusMessage = "Booking submitted! We sent a confirmation link to {$email}.";
      } catch (mysqli_sql_exception $e) {
         error_log('book_form insert error: ' . $e->getMessage());
         $statusMessage = 'Could not save your booking right now. Please check your details and try again.';
      } finally {
         $connection->close();
      }
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Booking Status — Aban’s Saudi Odyssey</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <section class="booking" style="max-width: 650px; margin: 4rem auto; text-align: center;">
      <?php if ($statusMessage !== ''): ?>
         <h1 class="heading-title"><?= $isSuccess ? 'Booking Received' : 'Booking Notice' ?></h1>
         <p style="font-size: 1.5rem; margin: 1.5rem 0; color: <?= $isSuccess ? '#222' : '#b71c1c' ?>;">
            <?= htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8') ?>
         </p>
      <?php endif; ?>
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
         <a href="book.php" class="btn">Back to Booking</a>
         <a href="home.php" class="btn">Home</a>
      </div>
   </section>
</body>
</html>
