<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

function sendOdysseyEmail($toEmail, $toName, $subject, $htmlBody, &$errorOut = '') {
   $mail = new PHPMailer(true);

   try {
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com';
      $mail->SMTPAuth   = true;
      $mail->Username   = 'sajidha14@gmail.com';
      $mail->Password   = 'aynq qqkp vjae rnad';
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port       = 587;

      $mail->setFrom('sajidha14@gmail.com', "Aban's Saudi Odyssey");
      $mail->addAddress($toEmail, $toName);

      $mail->isHTML(true);
      $mail->Subject = $subject;
      $mail->Body    = $htmlBody;

      $mail->send();
      return true;
   } catch (Exception $e) {
      $errorOut = $mail->ErrorInfo ?: $e->getMessage();
      return false;
   }
}
?>