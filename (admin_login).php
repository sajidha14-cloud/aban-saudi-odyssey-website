<?php
   session_start();

   if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
      header('location:(admin_panel).php');
      exit;
   }

   $admin_pass = getenv('ADMIN_PASS') ?: 'AbanSaudiOdysseyTechSpark2026';
   $error = '';

   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = trim($_POST['username'] ?? '');
      $password = $_POST['password'] ?? '';

      if ($username !== '' && hash_equals($admin_pass, $password)) {
         session_regenerate_id(true);
         $_SESSION['admin_logged_in'] = true;
         $_SESSION['admin_username'] = $username;
         header('location:(admin_panel).php');
         exit;
      } else {
         $error = 'Invalid credentials. Please enter a username and the correct password.';
      }
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Login</title>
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
      }

      body{
         background: var(--light-bg);
         min-height: 100vh;
         display: flex;
         align-items: center;
         justify-content: center;
         padding: 2rem;
      }

      .login-box{
         width: 100%;
         max-width: 45rem;
         background: var(--white);
         padding: 3rem;
         border: var(--border);
         box-shadow: var(--box-shadow);
      }

      .login-box h1{
         font-size: 2.8rem;
         text-transform: uppercase;
         color: var(--black);
         text-align: center;
         margin-bottom: .6rem;
      }

      .login-box p.sub{
         font-size: 1.5rem;
         color: var(--light-black);
         text-align: center;
         margin-bottom: 2.5rem;
      }

      .inputBox{
         margin-bottom: 1.8rem;
      }

      .inputBox label{
         display: block;
         font-size: 1.5rem;
         color: var(--black);
         margin-bottom: .6rem;
      }

      .inputBox input{
         width: 100%;
         padding: 1.2rem 1.4rem;
         font-size: 1.6rem;
         color: var(--black);
         border: var(--border);
         background: var(--white);
      }

      .inputBox input:focus{
         background: var(--black);
         color: var(--white);
         outline: none;
      }

      .btn{
         width: 100%;
         background: var(--black);
         color: var(--white);
         font-size: 1.7rem;
         padding: 1.2rem;
         border: none;
         cursor: pointer;
         text-transform: uppercase;
         transition: .2s linear;
      }

      .btn:hover{
         background: var(--main-color);
      }

      .error-msg{
         background: #ffe6e6;
         color: #b30000;
         border: .1rem solid #b30000;
         padding: 1rem 1.2rem;
         font-size: 1.4rem;
         margin-bottom: 1.8rem;
         text-align: center;
      }

      .back-link{
         display: block;
         text-align: center;
         margin-top: 2rem;
         font-size: 1.4rem;
         color: var(--light-black);
         text-decoration: none;
      }

      .back-link:hover{
         color: var(--main-color);
      }
   </style>
</head>
<body>
   <?php include '(no_network).php'; ?>
   <div class="login-box">
      <h1>Admin Login</h1>
      <p class="sub">Aban’s Saudi Odyssey - Travel and Tourism</p>
      <?php include '(language_switcher).php'; ?>

      <?php if ($error !== ''): ?>
         <div class="error-msg"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form action="(admin_login).php" method="post">
         <div class="inputBox">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>
         </div>

         <div class="inputBox">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter admin password" required>
         </div>

         <button type="submit" class="btn">Login to Admin Panel</button>
      </form>

      <a href="home.php" class="back-link">← Back to Home</a>
   </div>
</body>
</html>
