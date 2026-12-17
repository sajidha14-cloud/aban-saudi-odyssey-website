<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

function sendOdysseyEmail($toEmail, $toName, $subject, $htmlBody, &$errorOut = '') {
   $host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
   $port = (int) (getenv('SMTP_PORT') ?: 587);
   $username = getenv('SMTP_USER') ?: 'sajidha14@gmail.com';
   $password = getenv('SMTP_PASS') ?: '';
   $fromEmail = getenv('SMTP_FROM') ?: $username;
   $fromName = getenv('SMTP_FROM_NAME') ?: "Aban's Saudi Odyssey";
   $secureMode = strtolower(getenv('SMTP_SECURE') ?: 'tls');

   if (empty($toEmail) || empty($username) || empty($password)) {
      $errorOut = 'SMTP credentials or recipient email missing.';
      error_log('(send_mail).php skipped: ' . $errorOut);
      return false;
   }

   $mail = new PHPMailer(true);

   try {
      $mail->CharSet = 'UTF-8';
      $mail->Timeout = 15;
      $mail->isSMTP();
      $mail->Host = $host;
      $mail->SMTPAuth = true;
      $mail->Username = $username;
      $mail->Password = $password;
      $mail->Port = $port;

      if ($secureMode === 'ssl' || $port === 465) {
         $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
      } else {
         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      }

      $mail->setFrom($fromEmail, $fromName);
      $mail->addAddress($toEmail, $toName);

      $mail->isHTML(true);
      $mail->Subject = $subject;
      $mail->Body = $htmlBody;

      $mail->send();
      return true;
   } catch (Exception $e) {
      $errorOut = $mail->ErrorInfo ?: $e->getMessage();
      error_log('sendOdysseyEmail error: ' . $errorOut);
      return false;
   }
}
