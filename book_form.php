<?php
   require '(send_mail).php';

   $connection = mysqli_connect('localhost', 'root', '', 'book_db');

   if (isset($_POST['send'])) {
      $name              = mysqli_real_escape_string($connection, $_POST['name']);
      $email             = mysqli_real_escape_string($connection, $_POST['email']);
      $phone             = mysqli_real_escape_string($connection, $_POST['phone']);
      $address           = mysqli_real_escape_string($connection, $_POST['address']);
      $location          = mysqli_real_escape_string($connection, $_POST['location']);
      $guests            = mysqli_real_escape_string($connection, $_POST['guests']);
      $airline           = mysqli_real_escape_string($connection, $_POST['airline']);
      $departure_airport = mysqli_real_escape_string($connection, $_POST['departure_airport']);
      $arrivals          = mysqli_real_escape_string($connection, $_POST['arrivals']);
      $leaving           = mysqli_real_escape_string($connection, $_POST['leaving']);

      $token = bin2hex(random_bytes(16));

      $request = "INSERT INTO book_form(name, email, phone, address, location, guests, airline, departure_airport, arrivals, leaving, status, token) 
                  VALUES('$name','$email','$phone','$address','$location','$guests','$airline','$departure_airport','$arrivals','$leaving','Pending','$token')";

      if (mysqli_query($connection, $request)) {
         $confirmLink = "http://localhost/ksa_travel/(confirm_booking).php?token=" . $token;

         $subject = "Confirm Your Booking - Aban's Saudi Odyssey";
         $body = "
            <div style='font-family:Poppins,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #222;padding:24px;'>
               <h2 style='color:#8e44ad;'>Assalamu Alaikum $name,</h2>
               <p>Thank you for choosing <strong>Aban’s Saudi Odyssey</strong>! We received a booking request for <strong>$location</strong>.</p>
               <p><strong>Airline:</strong> $airline<br>
               <strong>Departure Airport:</strong> $departure_airport<br>
               <strong>Arrival Date:</strong> $arrivals<br>
               <strong>Leaving Date:</strong> $leaving</p>
               <p>Please click the button below to confirm that you booked through our website:</p>
               <p style='margin:24px 0;'>
                  <a href='$confirmLink' style='background:#8e44ad;color:#fff;padding:12px 24px;text-decoration:none;font-weight:bold;'>
                     Confirm My Booking
                  </a>
               </p>
               <p style='color:#777;font-size:13px;'>If you did not make this request, please ignore this email.</p>
            </div>
         ";

         sendOdysseyEmail($email, $name, $subject, $body);
      }
   }
?>