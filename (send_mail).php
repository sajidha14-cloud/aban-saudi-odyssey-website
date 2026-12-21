<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

function sendViaAppsScript(string $webhookUrl, string $secret, string $fromName, string $toEmail, string $subject, string $htmlBody, string &$errorOut): bool {
   if (!function_exists('curl_init')) {
      $errorOut = 'PHP cURL extension is not enabled.';
      return false;
   }

   $payload = json_encode([
      'secret'   => $secret,
      'to'       => $toEmail,
      'subject'  => $subject,
      'htmlBody' => $htmlBody,
      'fromName' => $fromName,
   ], JSON_UNESCAPED_UNICODE);

   $ch = curl_init($webhookUrl);
   curl_setopt_array($ch, [
      CURLOPT_POST           => true,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_FOLLOWLOCATION => true, // Required for Google Apps Script 302 redirects
      CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
      CURLOPT_POSTFIELDS     => $payload,
      CURLOPT_TIMEOUT        => 20,
   ]);

   $responseBody = curl_exec($ch);
   $curlErr      = curl_error($ch);
   $httpCode     = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
   curl_close($ch);

   if ($responseBody === false) {
      $errorOut = 'Apps Script request failed: ' . $curlErr;
      return false;
   }

   if ($httpCode < 200 || $httpCode >= 300) {
      $errorOut = 'Apps Script HTTP ' . $httpCode . ': ' . $responseBody;
      return false;
   }

   $decoded = json_decode($responseBody, true);
   if (is_array($decoded) && isset($decoded['ok']) && $decoded['ok'] === true) {
      return true;
   }

   $errorOut = 'Apps Script error: ' . ($decoded['error'] ?? $responseBody);
   return false;
}

function sendOdysseyEmail($toEmail, $toName, $subject, $htmlBody, &$errorOut = '') {
   $toEmail = trim((string) $toEmail);
   if ($toEmail === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
      $errorOut = 'Invalid or missing recipient email address.';
      error_log('sendOdysseyEmail error: ' . $errorOut);
      return false;
   }

   $fromName      = trim((string) (getenv('SMTP_FROM_NAME') ?: "Aban's Saudi Odyssey"));
   $webhookUrl    = trim((string) (getenv('MAIL_WEBHOOK_URL') ?: ''));
   $webhookSecret = trim((string) (getenv('MAIL_WEBHOOK_SECRET') ?: ''));

   if ($webhookUrl !== '' && $webhookSecret !== '') {
      $ok = sendViaAppsScript($webhookUrl, $webhookSecret, $fromName, $toEmail, (string) $subject, (string) $htmlBody, $errorOut);
      if (!$ok) {
         error_log('sendOdysseyEmail error: ' . $errorOut);
      }
      return $ok;
   }

   // Fallback to SMTP (only works where outbound SMTP ports are open)
   $fromEmail  = trim((string) (getenv('SMTP_FROM') ?: getenv('SMTP_USER') ?: 'sajidha14@gmail.com'));
   $host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
   $port       = (int) (getenv('SMTP_PORT') ?: 587);
   $username   = getenv('SMTP_USER') ?: '';
   $password   = getenv('SMTP_PASS') ?: '';
   $secureMode = strtolower(getenv('SMTP_SECURE') ?: 'tls');

   if ($username === '' || $password === '') {
      $errorOut = 'MAIL_WEBHOOK_URL/MAIL_WEBHOOK_SECRET not configured and SMTP credentials are missing.';
      error_log('sendOdysseyEmail error: ' . $errorOut);
      return false;
   }

   $mail = new PHPMailer(true);

   try {
      $mail->CharSet    = 'UTF-8';
      $mail->Timeout    = 15;
      $mail->isSMTP();
      $mail->Host       = $host;
      $mail->SMTPAuth   = true;
      $mail->Username   = $username;
      $mail->Password   = $password;
      $mail->Port       = $port;
      $mail->SMTPSecure = ($secureMode === 'ssl' || $port === 465)
         ? PHPMailer::ENCRYPTION_SMTPS
         : PHPMailer::ENCRYPTION_STARTTLS;

      $mail->setFrom($fromEmail, $fromName);
      $mail->addAddress($toEmail, (string) $toName);

      $mail->isHTML(true);
      $mail->Subject = (string) $subject;
      $mail->Body    = (string) $htmlBody;

      $mail->send();
      return true;
   } catch (Exception $e) {
      $errorOut = $mail->ErrorInfo ?: $e->getMessage();
      error_log('sendOdysseyEmail error: ' . $errorOut);
      return false;
   }
}
