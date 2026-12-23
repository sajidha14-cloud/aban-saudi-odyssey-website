<?php
   require_once __DIR__ . '/db_connect.php';

   $connection = get_db_connection();
   $dbReviews = [];

   if ($connection) {
      try {
         $stmt = $connection->prepare('SELECT id, user_name, rating, review_text, avatar_path FROM reviews ORDER BY id DESC');
         $stmt->execute();
         $res = $stmt->get_result();
         if ($res) {
            while ($r = $res->fetch_assoc()) {
               $dbReviews[] = $r;
            }
         }
         $stmt->close();
      } catch (mysqli_sql_exception $e) {
         error_log('about.php reviews query failed: ' . $e->getMessage());
      } finally {
         $connection->close();
      }
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
    <style>
        .review-notice {
            max-width: 72rem;
            margin: 0 auto 2rem;
            padding: 1.2rem 1.8rem;
            font-size: 1.5rem;
            text-align: center;
            border: .1rem solid #222;
        }
        .review-notice.success {
            background: #e8f5e9;
            color: #1b5e20;
            border-color: #2e7d32;
        }
        .review-notice.error {
            background: #ffebee;
            color: #b71c1c;
            border-color: #c62828;
        }
        .add-review-section {
            padding: 4rem 10%;
            background: #f7f4ec;
        }
        .add-review-card {
            max-width: 72rem;
            margin: 0 auto;
            background: #fff;
            border: .1rem solid #222;
            padding: 2.8rem;
            box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .08);
        }
        .add-review-card h2 {
            font-size: 2.4rem;
            color: #222;
            margin-bottom: 2rem;
            text-transform: uppercase;
            text-align: center;
        }
        .rev-field {
            margin-bottom: 1.8rem;
        }
        .rev-field label.rev-label {
            display: block;
            font-size: 1.5rem;
            font-weight: 500;
            color: #222;
            margin-bottom: .7rem;
        }
        .rev-field input[type="text"],
        .rev-field textarea {
            width: 100%;
            padding: 1.1rem 1.4rem;
            font-size: 1.5rem;
            font-family: 'Poppins', sans-serif;
            border: .1rem solid #222;
            background: #fff;
            text-transform: none;
        }
        .photo-source-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.2rem;
            align-items: center;
        }
        .photo-source-row input[type="file"] {
            font-size: 1.4rem;
            flex: 1;
            min-width: 20rem;
        }
        .cam-btn {
            background: #222;
            color: #fff;
            border: none;
            padding: .9rem 1.6rem;
            font-size: 1.4rem;
            cursor: pointer;
            transition: .2s linear;
        }
        .cam-btn:hover {
            background: #8e44ad;
        }
        #cameraBox {
            display: none;
            margin-top: 1.2rem;
            padding: 1.2rem;
            border: .1rem dashed #8e44ad;
            background: #faf7fc;
            text-align: center;
        }
        #cameraBox.active {
            display: block;
        }
        #cameraVideo {
            width: 100%;
            max-width: 32rem;
            border-radius: .4rem;
            background: #000;
        }
        .avatar-preview-wrap {
            margin-top: 1.2rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }
        #avatarPreview {
            width: 6.4rem;
            height: 6.4rem;
            border-radius: 50%;
            object-fit: cover;
            border: .2rem solid #8e44ad;
        }
        .star-picker {
            display: inline-flex;
            gap: .6rem;
            font-size: 2.4rem;
            color: #ccc;
            cursor: pointer;
        }
        .star-picker i.active {
            color: #f1c40f;
        }
        .rev-submit-btn {
            background: #8e44ad;
            color: #fff;
            border: none;
            padding: 1.2rem 3rem;
            font-size: 1.6rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: .2s linear;
            width: 100%;
        }
        .rev-submit-btn:hover {
            background: #222;
        }
    </style>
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
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="package.php">Package</a>
            <a href="book.php">Book</a>
        </nav>
        <?php include '(language_switcher).php'; ?>
        <div id="menu-btn" class="fas fa-bars"></div>
    </section>
    <div class="heading" style="background:url(images/About-Us-Heading.png) no-repeat">
        <h1>About Us</h1>
    </div>
    <section class="about">
        <div class="image">
            <img src="images/Home-About-Us.jpg" alt="">
        </div>
        <div class="content">
            <h3>WHY should you choose US?</h3>
            <p>Explore the best of Saudi Arabia with tailored itineraries crafted by local experts. We handle every detail, from seamless visas and flights to handpicked stays across Riyadh, AlUla, and the Red Sea. Enjoy authentic cultural experiences and hidden gems that go far beyond standard tourist routes.</p>
            <p>Our dedicated 24/7 support ensures a smooth, stress-free journey from arrival to departure. Choose us for honest pricing, personalized service, and unforgettable memories across the Kingdom.</p>
            <div class="icons-container">
                <div class="icons">
                    <i class="fas fa-map"></i>
                    <span>Top Saudi Destinations</span>
                </div>
                <div class="icons">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Affordable Prices</span>
                </div>
                <div class="icons">
                    <i class="fas fa-headset"></i>
                    <span>24/7 Guide Services</span>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews" id="reviewsSection">
        <h1 class="heading-title">Clients' Reviews About Us</h1>

        <?php if (isset($_GET['review_submitted'])): ?>
            <div class="review-notice success">Thank you! Your review has been published.</div>
        <?php endif; ?>

        <div class="swiper reviews-slider">
            <div class="swiper-wrapper">
                <?php foreach ($dbReviews as $rev): ?>
                    <?php
                        $starCount = max(1, min(5, (int)($rev['rating'] ?? 5)));
                        $avatarSrc = trim((string)($rev['avatar_path'] ?? ''));
                        $isValidAvatar = (
                            $avatarSrc !== '' &&
                            (
                                preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,[A-Za-z0-9+\/=]+$/', $avatarSrc) ||
                                preg_match('/^[a-zA-Z0-9_\-\/\.]+$/', $avatarSrc)
                            )
                        );
                        if (!$isValidAvatar) {
                            $avatarSrc = 'images/default_avatar.png';
                        }
                        $reviewerName = htmlspecialchars((string)($rev['user_name'] ?? 'Traveller'), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="swiper-slide slide">
                        <div class="stars">
                            <?php for ($s = 0; $s < $starCount; $s++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p><?= htmlspecialchars((string)($rev['review_text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                        <h3><?= $reviewerName ?></h3>
                        <span>Traveller</span>
                        <img src="<?= htmlspecialchars($avatarSrc, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $reviewerName ?>">
                    </div>
                <?php endforeach; ?>

                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>This was the best trip ever to the Red Sea. Me and my partner went seadiving, ate seafood, and swam in the warm swimming pool. 5 STARS! No exceptions!</p>
                    <h3>Sara John</h3>
                    <span>Traveller</span>
                    <img src="images/Sara-John-Traveller.png" alt="">
                </div>
                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>The Qiddiya Package was the best package ever! I went to Six Flags Qiddiya City, and Aquarabia. I also went to the National Golf Club near Qiddiya City. I enjoyed every ride. They gave me a resort in Al-Muzzhamiya. The best day ever. 5 STARS! No exceptions!</p>
                    <h3>Smith Doe</h3>
                    <span>Traveller</span>
                    <img src="images/Smith-Joe-Traveller.png" alt="">
                </div>
                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>This was my first time visiting the holy cities of Mecca and Medina. I always wished to go there and perform Hajj. Now I even went to the Prophet's Mosque. Thank you for making this dream possible with such cheap prices. 4 STARS! No exceptions! May Allah bless you!</p>
                    <h3>Muhammed Ali bin Qasmi bin Salman bin Abdulaziz bin Saud</h3>
                    <span>Traveller</span>
                    <img src="images/Muhammed-Ali-bin-Qasmi-bin-Salman-bin-Abdulaziz-bin-Saud-Traveller.png" alt="">
                </div>
                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>I am an US archaeologist. I have visited Al Ula, and lo, so many historic sites. I studied them. Thank you for this package. 4 STARS!</p>
                    <h3>John Doe</h3>
                    <span>Traveller</span>
                    <img src="images/John-Doe-Travleller.png" alt="">
                </div>
                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>I always wished to visit Riyadh. You made that dream possible. I explored places, went to skyscrapers, and eat some fancy food in some fancy restuarants. Thank you for making my wish possible. 5 STARS! No exceptions!</p>
                    <h3>Adam Wood</h3>
                    <span>Traveller</span>
                    <img src="images/Adam-Wood-Traveller.png" alt="">
                </div>
                <div class="swiper-slide slide">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>I went to Abha. The view was great. All of this was possible cheaply. 5 STARS!</p>
                    <h3>Alina John</h3>
                    <span>Traveller</span>
                    <img src="images/Lara-John-Traveller.jpg" alt="">
                </div>
            </div>
        </div>
    </section>

    <section class="add-review-section" id="addReviewSection">
        <div class="add-review-card">
            <h2>Leave Your Review</h2>

            <?php if (isset($_GET['review_error'])): ?>
                <div class="review-notice error">
                    <?= $_GET['review_error'] === 'db_error'
                        ? 'Could not save your review right now. Please try again.'
                        : 'Please fill in your name and review before submitting.' ?>
                </div>
            <?php endif; ?>

            <form action="submit_review.php" method="post" enctype="multipart/form-data" id="reviewForm">
                <div class="rev-field">
                    <label class="rev-label">Profile Picture (Upload File or Use Camera):</label>
                    <div class="photo-source-row">
                        <input type="file" name="photo_file" id="photoFileInput" accept="image/*">
                        <button type="button" class="cam-btn" id="openCameraBtn">
                            <i class="fas fa-camera"></i> Use Camera
                        </button>
                    </div>
                    <input type="hidden" name="camera_data" id="cameraDataInput">

                    <div id="cameraBox">
                        <video id="cameraVideo" autoplay playsinline></video>
                        <canvas id="cameraCanvas" style="display:none;"></canvas>
                        <div style="margin-top:1rem;display:flex;gap:1rem;justify-content:center;">
                            <button type="button" class="cam-btn" id="snapPhotoBtn">Take Photo</button>
                            <button type="button" class="cam-btn" id="closeCameraBtn">Close Camera</button>
                        </div>
                    </div>

                    <div class="avatar-preview-wrap">
                        <img id="avatarPreview" src="images/default_avatar.png" alt="Profile preview">
                        <span style="font-size:1.35rem;color:#555;">Selected profile photo preview</span>
                    </div>
                </div>

                <div class="rev-field">
                    <label class="rev-label" for="userNameInput">Your Name:</label>
                    <input type="text" id="userNameInput" name="user_name" placeholder="Enter your name..." required>
                </div>

                <div class="rev-field">
                    <label class="rev-label">How Many Stars?</label>
                    <div class="star-picker" id="starPicker">
                        <i class="fas fa-star active" data-val="1"></i>
                        <i class="fas fa-star active" data-val="2"></i>
                        <i class="fas fa-star active" data-val="3"></i>
                        <i class="fas fa-star active" data-val="4"></i>
                        <i class="fas fa-star active" data-val="5"></i>
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" value="5">
                </div>

                <div class="rev-field">
                    <label class="rev-label" for="reviewTextInput">Your Review:</label>
                    <textarea id="reviewTextInput" name="review_text" rows="4" placeholder="Share your experience traveling with Aban’s Saudi Odyssey..." required></textarea>
                </div>

                <button type="submit" class="rev-submit-btn">Submit Review</button>
            </form>
        </div>
    </section>

    <section class="footer">
        <div class="box-container">
            <div class="box">
                <h3>Quick Links</h3>
                <a href="home.php"> <i class="fas fa-angle-right"></i> Home</a>
                <a href="about.php"> <i class="fas fa-angle-right"></i> About</a>
                <a href="package.php"> <i class="fas fa-angle-right"></i> Package</a>
                <a href="book.php"> <i class="fas fa-angle-right"></i> Book</a>             
            </div>
            <div class="box">
                <h3>Extra Links</h3>
                <a href="(ask_questions).php"> <i class="fas fa-angle-right"></i> Ask questions</a>      
                <a href="about.php"> <i class="fas fa-angle-right"></i> About Us</a>
                <a href="(privacy policy).php"> <i class="fas fa-angle-right"></i> Privacy Policy</a>    
                <a href="(terms_of_use).php"> <i class="fas fa-angle-right"></i> Terms of Use</a>           
            </div>
            <div class="box">
                <h3>Contact Information</h3>
                <a href="#"> <i class="fas fa-phone"></i> +966 121-141-9121</a>
                <a href="#"> <i class="fas fa-phone"></i> +966 111-219-2141</a>
                <a href="#"> <i class="fas fa-envelope"></i> abanssaudiodyssey@gmail.com</a>
                <a href="https://www.google.com/maps/place/Riyad+Bank+ATM/@24.732917,46.8188418,17z/data=!3m1!4b1!4m6!3m5!1s0x3e2f01c59916a239:0x5cf0c8fcade9a693!8m2!3d24.7329121!4d46.8214167!16s%2Fg%2F11k7jqmpts!5m1!1e1?entry=ttu&g_ep=EgoyMDI2MTExMC4wIKXMDSoASAFQAw%3D%3D"> <i class="fas fa-map-marker-alt"></i> 2596 العريجاء, An Nasim Al Gharbi, Riyadh 14231</a>
            </div>
            <div class="box">
                <h3>Follow Us</h3>
                <a href="https://www.facebook.com/ALYasmin/"> <i class="fab fa-facebook-f"></i> Facebook</a>
                <a href="https://x.com/ataaeduco/status/1692981166364618969?lang=bn"> <i class="fab fa-twitter"></i> Twitter</a>
                <a href="https://www.instagram.com/p/DXEG0-TjGAI/"> <i class="fab fa-instagram"></i> Instagram</a>
                <a href="https://sa.linkedin.com/company/al-yasmin-international-school"> <i class="fab fa-linkedin-in"></i> LinkedIn</a>
            </div>
           <div class="box">
            <h3>download the app</h3>
            <a href="download.php?type=computer"> <i class="fas fa-desktop"></i> download for computer </a>
            <a href="download.php?type=phone"> <i class="fas fa-mobile-alt"></i> download for phone </a>
         </div>
        </div>
        <div class="credit">Created by <span>Aban Adam Syed Gavasker Hyder</span> | All rights reserved!</div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        (function () {
            const stars = document.querySelectorAll('#starPicker i');
            const ratingInput = document.getElementById('ratingInput');
            const photoFileInput = document.getElementById('photoFileInput');
            const cameraDataInput = document.getElementById('cameraDataInput');
            const avatarPreview = document.getElementById('avatarPreview');
            const openCameraBtn = document.getElementById('openCameraBtn');
            const closeCameraBtn = document.getElementById('closeCameraBtn');
            const snapPhotoBtn = document.getElementById('snapPhotoBtn');
            const cameraBox = document.getElementById('cameraBox');
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('cameraCanvas');
            let stream = null;

            function setRating(val) {
                ratingInput.value = val;
                stars.forEach((s) => {
                    s.classList.toggle('active', Number(s.dataset.val) <= val);
                });
            }

            stars.forEach((star) => {
                star.addEventListener('click', () => setRating(Number(star.dataset.val)));
            });

            photoFileInput.addEventListener('change', () => {
                const file = photoFileInput.files && photoFileInput.files[0];
                if (!file) return;
                cameraDataInput.value = '';
                const reader = new FileReader();
                reader.onload = (ev) => {
                    avatarPreview.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });

            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach((t) => t.stop());
                    stream = null;
                }
                cameraBox.classList.remove('active');
            }

            openCameraBtn.addEventListener('click', async () => {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    alert('Camera access is not supported in this browser.');
                    return;
                }
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                    video.srcObject = stream;
                    cameraBox.classList.add('active');
                } catch (err) {
                    alert('Could not access camera. Please allow camera permission or upload an image file.');
                }
            });

            snapPhotoBtn.addEventListener('click', () => {
                if (!stream) return;
                canvas.width = video.videoWidth || 320;
                canvas.height = video.videoHeight || 240;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                cameraDataInput.value = dataUrl;
                photoFileInput.value = '';
                avatarPreview.src = dataUrl;
                stopCamera();
            });

            closeCameraBtn.addEventListener('click', stopCamera);
        })();
    </script>
</body>
</html>
