<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ask Questions</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

      :root{
         --main-color:#8e44ad;
         --black:#222;
         --white:#fff;
         --light-black:#777;
         --light-white:#fff9;
         --dark-bg:rgba(0,0,0,.7);
         --light-bg:#eee;
         --border:.1rem solid var(--black);
         --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
         --text-shadow:0 1.5rem 3rem rgba(0,0,0,.3);
      }

      *{
         font-family: 'Poppins', sans-serif;
         margin:0; padding:0;
         box-sizing: border-box;
         outline: none; border:none;
         text-decoration: none;
      }

      html{
         font-size: 62.5%;
         overflow-x: hidden;
      }

      section{
         padding:5rem 10%;
      }

      .heading-title{
         text-align: center;
         margin-bottom: 3rem;
         font-size: 6rem;
         text-transform: uppercase;
         color:var(--black);
      }

      .btn{
         display: inline-block;
         background: var(--black);
         margin-top: 1rem;
         color:var(--white);
         font-size: 1.7rem;
         padding:1rem 3rem;
         cursor: pointer;
         transition: .2s linear;
      }

      .btn:hover{
         background: var(--main-color);
      }

      .header{
         position: sticky;
         top:0; left:0; right:0;
         z-index: 1000;
         background-color: var(--white);
         display: flex;
         padding-top: 2rem;
         padding-bottom: 2rem;
         box-shadow: var(--box-shadow);
         align-items: center;
         justify-content: space-between;
      }

      .header .logo{
         font-size: 2.2rem;
         color:var(--black);
         font-weight: 500;
      }
      
      .header .navbar a{
         font-size: 2rem;
         margin-left: 2rem;
         color:var(--black);
      }

      .header .navbar a:hover{
         color:var(--main-color);
      }

      #menu-btn{
         font-size: 2.5rem;
         cursor: pointer;
         color:var(--black);
         display: none;
      }

      .questions .subtitle{
         text-align: center;
         font-size: 1.7rem;
         color:var(--light-black);
         margin-bottom: 3rem;
         line-height: 2;
      }

      .questions .question-form{
         padding:2rem;
         background: var(--light-bg);
         max-width: 70rem;
         margin: 0 auto;
      }

      .questions .question-form .inputBox{
         margin-bottom: 1.5rem;
      }

      .questions .question-form .inputBox label{
         display: block;
         font-size: 1.6rem;
         color:var(--light-black);
         margin-bottom: .5rem;
      }

      .questions .question-form .inputBox input,
      .questions .question-form .inputBox textarea{
         width: 100%;
         padding:1.2rem 1.4rem;
         font-size: 1.6rem;
         color:var(--light-black);
         border:var(--border);
         background: var(--white);
         resize: vertical;
      }

      .questions .question-form .inputBox input:focus,
      .questions .question-form .inputBox textarea:focus{
         background: var(--black);
         color:var(--white);
      }

      .questions .question-form .inputBox input:focus::placeholder,
      .questions .question-form .inputBox textarea:focus::placeholder{
         color:var(--light-white);
      }

      .questions .success-msg{
         display: none;
         margin-top: 1.5rem;
         padding: 1.2rem;
         background: var(--main-color);
         color: var(--white);
         font-size: 1.6rem;
         text-align: center;
      }

      @media (max-width:1200px){
         section{
            padding:3rem 5%;
         }
      }

      @media (max-width:991px){
         html{
            font-size: 55%;
         }
         section{
            padding:3rem 2rem;
         }
      }

      @media (max-width:768px){
         .heading-title{
            font-size: 4rem;
         }

         #menu-btn{
            display: inline-block;
            transition: .2s linear;
         }

         #menu-btn.fa-times{
            transform: rotate(180deg);
         }

         .header .navbar{
            position: absolute;
            top:99%; left:0; right:0;
            background-color: var(--white);
            border-top: var(--border);
            padding:2rem;
            transition: .2s linear;
            clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
         }

         .header .navbar.active{
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
         }

         .header .navbar a{
            display: block;
            margin:2rem;
            text-align: center;
         }
      }

      @media (max-width:450px){
         html{
            font-size: 50%;
         }
         .heading-title{
            font-size: 3.5rem;
         }
      }
   </style>
</head>
<body>
   <?php include '(no_network).php'; ?>
   <?php include '(saudi_chatbot).php'; ?>
   <section class="header">
      <a href="home.php" class="logo">Aban’s Saudi Odyssey - Travel and Tourism</a>
      <nav class="navbar">
         <a href="home.php">Back to Home</a>
      </nav>
      <?php include '(language_switcher).php'; ?>
      <div id="menu-btn" class="fas fa-bars"></div>
   </section>
   <section class="questions">
      <h1 class="heading-title">Ask Questions</h1>
      <p class="subtitle">Have questions about our KSA tour packages, Riyadh &amp; AlUla itineraries, or bookings? Feel free to reach out to us!</p>

      <form action="(question_form).php" method="post" class="question-form" id="questionForm">
         <div class="inputBox">
            <label for="name">Your Name :</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>
         </div>

         <div class="inputBox">
            <label for="email">Your Email :</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
         </div>

         <div class="inputBox">
            <label for="question">Your Question :</label>
            <textarea id="question" name="question" rows="4" placeholder="Type your question about KSA tours..." required></textarea>
         </div>

         <input type="submit" value="Submit" class="btn" name="send">
         <div class="success-msg" id="successMsg">Thank you! Your question has been submitted to Aban’s Saudi Odyssey.</div>
      </form>
   </section>
   <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
   <script>
      let menu = document.querySelector('#menu-btn');
      let navbar = document.querySelector('.header .navbar');

      menu.onclick = () =>{
         menu.classList.toggle('fa-times');
         navbar.classList.toggle('active');
      };

      window.onscroll = () =>{
         menu.classList.remove('fa-times');
         navbar.classList.remove('active');
      };

      let questionForm = document.querySelector('#questionForm');

      if (questionForm) {
         questionForm.onsubmit = (e) => {
            e.preventDefault();

            let formData = new FormData(questionForm);
            formData.append('send', 'submit');

            fetch('(question_form).php', {
               method: 'POST',
               body: formData
            })
            .then(async (res) => {
               const data = (await res.text()).trim();
               if (!res.ok) {
                  alert(data || 'Could not submit your question. Please try again.');
                  return;
               }
               if (data !== '') {
                  alert('Server message: ' + data);
               } else {
                  alert('Thank you! You have successfully submitted your question to Aban’s Saudi Odyssey.');
               }
               window.location.href = 'home.php';
            })
            .catch((err) => {
               alert('Network error: ' + err);
            });
         };
      }
   </script>
</body>
</html>
