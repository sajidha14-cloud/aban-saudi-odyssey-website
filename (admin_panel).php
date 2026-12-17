<?php
   session_start();

   if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
      header('location:(admin_login).php');
      exit;
   }

   if (isset($_GET['logout'])) {
      $_SESSION = [];
      session_destroy();
      header('location:home.php');
      exit;
   }

   require_once __DIR__ . '/db_connect.php';
   require_once __DIR__ . '/(send_mail).php';

   $adminUsername = $_SESSION['admin_username'] ?? 'Admin';
   $connection = get_db_connection();

   if (!$connection) {
      die('Database connection is currently unavailable. Please check your TiDB Cloud environment variables.');
   }

   $replyAlert = $_SESSION['reply_alert'] ?? '';
   unset($_SESSION['reply_alert']);

   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_question'])) {
      $qId        = (int)($_POST['question_id'] ?? 0);
      $answerText = trim($_POST['answer'] ?? '');

      if ($qId > 0 && $answerText !== '') {
         try {
            $selStmt = $connection->prepare('SELECT id, name, email, question FROM questions_form WHERE id = ? LIMIT 1');
            $selStmt->bind_param('i', $qId);
            $selStmt->execute();
            $qRes = $selStmt->get_result();
            $qRow = $qRes ? $qRes->fetch_assoc() : null;
            $selStmt->close();

            if ($qRow) {
               $safeName     = htmlspecialchars((string)($qRow['name'] ?? ''), ENT_QUOTES, 'UTF-8');
               $safeQuestion = nl2br(htmlspecialchars((string)($qRow['question'] ?? ''), ENT_QUOTES, 'UTF-8'));
               $safeAnswerHtml = nl2br(htmlspecialchars($answerText, ENT_QUOTES, 'UTF-8'));

               $subject = "Reply to Your Question - Aban's Saudi Odyssey";
               $body = "
                  <div style='font-family:Poppins,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #222;padding:24px;'>
                     <h2 style='color:#8e44ad;'>Assalamu Alaikum {$safeName},</h2>
                     <p>Thank you for reaching out to <strong>Aban’s Saudi Odyssey</strong>! Here is our response to your question:</p>
                     <div style='background:#f4f4f4;padding:12px 16px;border-left:4px solid #222;margin:16px 0;'>
                        <strong>Your Question:</strong><br>{$safeQuestion}
                     </div>
                     <div style='background:#f9f2fc;padding:12px 16px;border-left:4px solid #8e44ad;margin:16px 0;'>
                        <strong>Our Answer:</strong><br>{$safeAnswerHtml}
                     </div>
                     <p>If you have any further questions about KSA tours, Riyadh, or AlUla, feel free to reach out anytime!</p>
                  </div>
               ";

               $mailErr = '';
               if (sendOdysseyEmail($qRow['email'], $qRow['name'], $subject, $body, $mailErr)) {
                  $updStmt = $connection->prepare("UPDATE questions_form SET answer = ?, status = 'Answered' WHERE id = ?");
                  $updStmt->bind_param('si', $answerText, $qId);
                  $updStmt->execute();
                  $updStmt->close();
                  $_SESSION['reply_alert'] = 'Reply sent to ' . $qRow['email'] . '!';
               } else {
                  $_SESSION['reply_alert'] = 'Failed to send email. Check your SMTP settings in Render Environment Variables.';
               }
            }
         } catch (mysqli_sql_exception $e) {
            error_log('(admin_panel).php reply error: ' . $e->getMessage());
            $_SESSION['reply_alert'] = 'Database error while saving the reply.';
         }
      }

      $connection->close();
      header('Location: (admin_panel).php');
      exit;
   }

   $bookingRows = [];
   $questionRows = [];

   try {
      $bRes = $connection->query('SELECT * FROM book_form ORDER BY id ASC');
      if ($bRes) {
         while ($r = $bRes->fetch_assoc()) {
            $bookingRows[] = $r;
         }
         $bRes->free();
      }

      $qRes = $connection->query('SELECT * FROM questions_form ORDER BY id ASC');
      if ($qRes) {
         while ($r = $qRes->fetch_assoc()) {
            $questionRows[] = $r;
         }
         $qRes->free();
      }
   } catch (mysqli_sql_exception $e) {
      error_log('(admin_panel).php load error: ' . $e->getMessage());
   } finally {
      $connection->close();
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Panel</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

      :root{
         --main-color:#8e44ad;
         --black:#222;
         --white:#fff;
         --light-black:#777;
         --light-bg:#eee;
         --border:.1rem solid var(--black);
         --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
      }

      *{
         font-family: 'Poppins', sans-serif;
         margin:0; padding:0;
         box-sizing: border-box;
      }

      html{
         font-size: 62.5%;
         overflow-x: hidden;
      }

      body{
         background: var(--light-bg);
      }

      .header{
         position: sticky;
         top:0; left:0; right:0;
         z-index: 1000;
         background-color: var(--white);
         display: flex;
         padding: 2rem 10%;
         box-shadow: var(--box-shadow);
         align-items: center;
         justify-content: space-between;
      }

      .header .logo{
         font-size: 2.2rem;
         color:var(--black);
         font-weight: 500;
         text-decoration: none;
      }

      .header .navbar a{
         font-size: 1.8rem;
         margin-left: 2rem;
         color:var(--black);
         text-decoration: none;
      }

      .header .navbar a:hover{
         color:var(--main-color);
      }

      section{
         padding: 4rem 10%;
      }

      .heading-title{
         text-align: center;
         margin-bottom: 2.5rem;
         font-size: 4rem;
         text-transform: uppercase;
         color:var(--black);
      }

      .table-wrapper{
         background: var(--white);
         border: var(--border);
         box-shadow: var(--box-shadow);
         overflow-x: auto;
         margin-bottom: 5rem;
      }

      table{
         width: 100%;
         border-collapse: collapse;
         font-size: 1.5rem;
      }

      th, td{
         padding: 1.2rem 1.4rem;
         text-align: left;
         border-bottom: .1rem solid #ddd;
         white-space: nowrap;
      }

      th{
         background: var(--black);
         color: var(--white);
         text-transform: uppercase;
         font-size: 1.4rem;
      }

      tr:nth-child(even){
         background: #fafafa;
      }

      tr:hover{
         background: #f3e8fa;
      }

      .badge {
         display: inline-block;
         padding: .4rem 1rem;
         border-radius: .4rem;
         font-size: 1.3rem;
         font-weight: 500;
         text-transform: uppercase;
      }

      .badge-pending {
         background: #fff3cd;
         color: #856404;
         border: .1rem solid #ffeeba;
      }

      .badge-confirmed {
         background: #d4edda;
         color: #155724;
         border: .1rem solid #c3e6cb;
      }

      .reply-form {
         display: flex;
         flex-direction: column;
         gap: .6rem;
         min-width: 26rem;
      }

      .reply-form textarea {
         width: 100%;
         padding: .8rem;
         font-size: 1.4rem;
         border: .1rem solid var(--black);
         font-family: 'Poppins', sans-serif;
         resize: vertical;
      }

      .reply-btn {
         background: var(--black);
         color: var(--white);
         padding: .7rem 1.4rem;
         font-size: 1.3rem;
         border: none;
         cursor: pointer;
         text-transform: uppercase;
         align-self: flex-start;
         transition: .2s linear;
      }

      .reply-btn:hover {
         background: var(--main-color);
      }

      .alert-banner {
         background: #d4edda;
         color: #155724;
         border: .1rem solid #c3e6cb;
         padding: 1.2rem 1.8rem;
         font-size: 1.5rem;
         margin-bottom: 2rem;
         text-align: center;
      }

      .wrap-text {
         white-space: normal;
         max-width: 30rem;
      }

      .empty-msg{
         text-align: center;
         padding: 2rem;
         color: var(--light-black);
      }
   </style>
</head>
<body>
   <?php include '(no_network).php'; ?>
   <section class="header">
      <a href="home.php" class="logo">Aban’s Saudi Odyssey - Admin Panel</a>
      <nav class="navbar">
         <a href="(admin_panel).php?logout=1">Logout</a>
      </nav>
      <?php include '(language_switcher).php'; ?>
   </section>

   <section>
    <h2 style="text-align: center; font-size: 2.4rem; color: var(--main-color); margin-bottom: 1.5rem;">
        Welcome, <?= htmlspecialchars((string)$adminUsername, ENT_QUOTES, 'UTF-8') ?>
    </h2>
      <h1 class="heading-title">Booking Requests</h1>
      <div class="table-wrapper">
         <table>
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Address</th>
                  <th>Location</th>
                  <th>Guests</th>
                  <th>Airline</th>
                  <th>Departure Airport</th>
                  <th>Arrivals</th>
                  <th>Leaving</th>
                  <th>Status</th>
               </tr>
            </thead>
            <tbody>
               <?php if (count($bookingRows) > 0): ?>
                  <?php foreach ($bookingRows as $row): ?>
                     <?php $status = (string)($row['status'] ?? 'Pending'); ?>
                     <tr>
                        <td><?= htmlspecialchars((string)($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['location'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['guests'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['airline'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['departure_airport'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['arrivals'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($row['leaving'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                           <span class="badge <?= strtolower($status) === 'confirmed' ? 'badge-confirmed' : 'badge-pending' ?>">
                              <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                           </span>
                        </td>
                     </tr>
                  <?php endforeach; ?>
               <?php else: ?>
                  <tr><td colspan="12" class="empty-msg">No bookings found yet.</td></tr>
               <?php endif; ?>
            </tbody>
         </table>
      </div>
      <?php if ($replyAlert !== ''): ?>
         <div class="alert-banner"><?= htmlspecialchars($replyAlert, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <h1 class="heading-title">Asked Questions (questions_form)</h1>
      <div class="table-wrapper">
         <table>
            <thead>
               <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Question</th>
                  <th>Status</th>
                  <th>Answer &amp; Send via Gmail</th>
               </tr>
            </thead>
            <tbody>
               <?php if (count($questionRows) > 0): ?>
                  <?php $qNum = 1; ?>
                  <?php foreach ($questionRows as $q): ?>
                     <?php $qStatus = (string)($q['status'] ?? 'Unanswered'); ?>
                     <tr>
                        <td><?= $qNum++ ?></td>
                        <td><?= htmlspecialchars((string)($q['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($q['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="wrap-text"><?= nl2br(htmlspecialchars((string)($q['question'] ?? ''), ENT_QUOTES, 'UTF-8')) ?></td>
                        <td>
                           <span class="badge <?= strtolower($qStatus) === 'answered' ? 'badge-confirmed' : 'badge-pending' ?>">
                              <?= htmlspecialchars($qStatus, ENT_QUOTES, 'UTF-8') ?>
                           </span>
                        </td>
                        <td>
                           <form action="" method="post" class="reply-form">
                              <input type="hidden" name="question_id" value="<?= (int)($q['id'] ?? 0) ?>">
                              <textarea name="answer" rows="2" placeholder="Type your reply..." required><?= htmlspecialchars((string)($q['answer'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                              <button type="submit" name="reply_question" class="reply-btn">
                                 <?= strtolower($qStatus) === 'answered' ? 'Send Updated Reply' : 'Submit & Email' ?>
                              </button>
                           </form>
                        </td>
                     </tr>
                  <?php endforeach; ?>
               <?php else: ?>
                  <tr><td colspan="6" class="empty-msg">No questions submitted yet.</td></tr>
               <?php endif; ?>
            </tbody>
         </table>
      </div>
   </section>
</body>
</html>
