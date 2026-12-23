<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <?php include '(saudi_chatbot).php'; ?>
   <?php include '(no_network).php'; ?>
   <div class="loader-container">
      <img src="images/Loading.gif" alt="">
      <h3>Aban’s Saudi Odyssey</h3>
      <p>Exploring the Kingdom of Saudi Arabia...</p>
   </div>
   <section class="header">
      <a href="home.php" class="logo notranslate">Aban’s Saudi Odyssey - Travel and Tourism</a>
      <div class="ksa-clock notranslate" id="ksaClock"></div>
      <nav class="navbar">
         <a href="home.php">home</a>
         <a href="about.php">about</a>
         <a href="package.php">package</a>
         <a href="book.php">book</a>
      </nav>
      <?php include '(language_switcher).php'; ?>
      <div id="menu-btn" class="fas fa-bars"></div>
   </section>
   <section class="home">
      <div class="swiper home-slider">
         <div class="swiper-wrapper">
            <div class="swiper-slide slide" style="background: url(images/Home-slide-1.jpg) no-repeat;">
               <div class="content">
                  <span>Explore, Discover, Travel</span>
                  <h3>Discover the Wonders of Saudi Arabia!</h3>
                  <a href="package.php" class="btn">Discover More</a>
               </div>
            </div>
            <div class="swiper-slide slide" style="background: url(images/Home-slide-2.jpg) no-repeat;">
               <div class="content">
                  <span>Explore, Discover, Travel</span>
                  <h3>Explore the Cities of Riyadh and much more!</h3>
                  <a href="package.php" class="btn">Discover More</a>
               </div>
            </div><div class="swiper-slide slide" style="background: url(images/Home-slide-3.jpg) no-repeat;">
               <div class="content">
                  <span>Explore, Discover, Travel</span>
                  <h3>Visit the Historical Sites of Saudi Arabia!</h3>
                  <a href="package.php" class="btn">Discover More</a>
               </div>
            </div>
         </div>
         <div class="swiper-button-next"></div>
         <div class="swiper-button-prev"></div>
      </div>
   </section>
   <section class="services">
      <h1 class="heading-title"> our services </h1>
      <div class="box-container">
         <div class="box">
            <img src="images/Services-Icon-1-Photoroom.png" alt="">
            <h3>Saudi Tourist eVisa Portal</h3>
         </div>
         <div class="box">
            <img src="images/Services-Icon-2-Photoroom.png" alt="">
            <h3>Packages</h3>
         </div>
         <div class="box">
            <img src="images/Services-Icon-3-Photoroom.png" alt="">
            <h3>City & Regional Guides</h3>
         </div>
         <div class="box">
            <img src="images/Services-Icon-4-Photoroom.png" alt="">
            <h3>Curated Itineraries</h3>
         </div>
         <div class="box">
            <img src="images/Services-Icon-5-Photoroom.png" alt="">
            <h3>Tours</h3>
         </div>
         <div class="box">
            <img src="images/Services-Icon-6-Photoroom.png" alt="">
            <h3>Multichannel Assistance</h3>
         </div>
      </div>
   </section>
   <section class="home-about">
      <div class="image">
         <img src="images/Home-About-Us.jpg" alt="">
      </div>
      <div class="content">
         <h3>About Us</h3>
         <p>We are a leading travel company from Saudi Arabia, dedicated to providing exceptional experiences for our clients. With years of experience in the industry, we strive to make every Saudi journey memorable and enjoyable. Let us take you on a journey of discovery and adventure through the rich culture and stunning landscapes of our beautiful kingdom.</p>
         <a href="about.php" class="btn">Read More</a>
      </div>
   </section>
   <section class="home-packages">
      <h1 class="heading-title">Our Packages</h1>
      <div class="box-container">
         <div class="box">
            <div class="image">
               <img src="images/Home-Packages-1.jpg" alt="">
            </div>
            <div class="content">
               <h3>3-Day All-Inclusive VIP Journey Through Qiddiya City</h3>
               <p>Indulge in an unforgettable 3-day VIP escape to Qiddiya, where every detail is curated for your comfort. Your stay includes premium hotel accommodations, complimentary breakfast each morning, all-inclusive dining, and seamless private transfers. Step past the crowds with exclusive access to top attractions, letting you focus purely on the thrill and wonder of Saudi Arabia’s capital of entertainment.</p>
               <a href="book.php" class="btn">Book Now</a>
            </div>
         </div>
         <div class="box">
            <div class="image">
               <img src="images/Home-Packages-2.jpg" alt="">
            </div>
            <div class="content">
               <h3>Experience the magic of the Red Sea on a 3-day coastal getaway</h3>
               <p>Discover the breathtaking beauty of the Red Sea on a 3-day coastal getaway. Enjoy crystal-clear waters, vibrant marine life, and pristine beaches. Our all-inclusive packages feature luxury accommodations, delicious cuisine, and exciting water activities for a truly unforgettable experience.</p>
               <a href="book.php" class="btn">Book Now</a>
            </div>
         </div>
         <div class="box">
            <div class="image">
               <img src="images/Home-Packages-3.jpg" alt="">
            </div>
            <div class="content">
               <h3>Connect with faith and history in the holy cities of Mecca and Medina</h3>
               <p>Embark on a deeply moving spiritual journey through the sacred cities of Mecca and Medina. Walk in the footsteps of the prophets as you immerse yourself in the rich history, heritage, and profound serenity of these holy sites. This thoughtfully curated package includes expert-led guided tours of key religious landmarks and a comfortable stay in a traditional-style hotel. (Please note: In accordance with local regulations, this package is exclusively available to Muslim travelers.)</p>
               <a href="book.php" class="btn">Book Now</a>
            </div>
         </div>
      </div>
      <div class="load-more"><a href="package.php" class="btn">Load More</a></div>
   </section>
   <section class="home-offer">
      <div class="content">
         <h3>Upto 80% off</h3>
         <p>The first 81 travelers to book with us can enjoy up to 80% off their selected package. Don't miss out on this incredible opportunity to save big on your next adventure!</p>
         <a href="book.php" class="btn">Book Now</a>
      </div>
   </section>
   <section class="footer">
      <div class="box-container">
         <div class="box">
            <h3>quick links</h3>
            <a href="home.php"> <i class="fas fa-angle-right"></i> home</a>
            <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
            <a href="package.php"> <i class="fas fa-angle-right"></i> package</a>
            <a href="book.php"> <i class="fas fa-angle-right"></i> book</a>
         </div>
         <div class="box">
            <h3>extra links</h3>
            <a href="(ask_questions).php"> <i class="fas fa-angle-right"></i> ask questions</a>
            <a href="about.php"> <i class="fas fa-angle-right"></i> about us</a>
            <a href="(privacy policy).php"> <i class="fas fa-angle-right"></i> privacy policy</a>
            <a href="(terms_of_use).php"> <i class="fas fa-angle-right"></i> terms of use</a>
         </div>
         <div class="box">
            <h3>contact info</h3>
            <a href=""> <i class="fas fa-phone"></i> +966-12-114-1916 </a>
            <a href=""> <i class="fas fa-phone"></i> +966-11-400-0000 </a>
            <a href=""> <i class="fas fa-envelope"></i> abanssaudiodyssey@gmail.com </a>
            <a href="https://www.google.com/maps/place/Riyad+Bank+ATM/@24.732917,46.8188418,17z/data=!3m1!4b1!4m6!3m5!1s0x3e2f01c59916a239:0x5cf0c8fcade9a693!8m2!3d24.7329121!4d46.8214167!16s%2Fg%2F11k7jqmpts!5m1!1e1?entry=ttu&g_ep=EgoyMDI2MTExMC4wIKXMDSoASAFQAw%3D%3D"> <i class="fas fa-map"></i> 2596 العريجاء, An Nasim Al Gharbi, Riyadh 14231 </a>
         </div>
         <div class="box">
            <h3>follow us</h3>
            <a href="https://www.facebook.com/ALYasmin/"> <i class="fab fa-facebook-f"></i> facebook </a>
            <a href="https://x.com/ataaeduco/status/2008833007017455900"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="https://www.instagram.com/p/DXEG0-TjGAI/"> <i class="fab fa-instagram"></i> instagram </a>
            <a href="https://www.linkedin.com/company/al-yasmin-international-school/home/"> <i class="fab fa-linkedin"></i> LinkedIn </a>
         </div>
         <div class="box">
            <h3>download the app</h3>
            <a href="download.php?type=computer"> <i class="fas fa-desktop"></i> download for computer </a>
            <a href="download.php?type=phone"> <i class="fas fa-mobile-alt"></i> download for phone </a>
         </div>
      </div>
      <div class="credit"> created by <span>Aban Adam Syed Gavasker Hyder</span> | all rights reserved! </div>
   </section>
   <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
   <script src="js/script.js"></script>
</body>
</html>
