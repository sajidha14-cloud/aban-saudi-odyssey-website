<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy</title>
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
            scroll-behavior: smooth;
        }

        section{
            padding:5rem 10%;
        }

        .header{
            position: sticky;
            top:0; left:0; right:0;
            z-index: 1000;
            background-color: var(--white);
            display: flex;
            padding:2rem 10%;
            box-shadow: var(--box-shadow);
            align-items: center;
            justify-content: space-between;
        }

        .header .logo{
            font-size: 2.5rem;
            color:var(--black);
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

        .privacy-policy{
            max-width: 100rem;
            margin: 0 auto;
        }

        .privacy-policy h1{
            text-align: center;
            margin-bottom: 3rem;
            font-size: 6rem;
            text-transform: uppercase;
            color:var(--black);
        }

        .privacy-policy h2{
            font-size: 2.5rem;
            color:var(--black);
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-left: 1.5rem;
            border-left: .4rem solid var(--main-color);
            text-transform: capitalize;
        }

        .privacy-policy p{
            font-size: 1.6rem;
            color:var(--light-black);
            line-height: 2;
            background: var(--light-bg);
            padding: 1.5rem 2rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width:1200px){
            section, .header{
                padding:3rem 5%;
            }
        }

        @media (max-width:991px){
            html{
                font-size: 55%;
            }
            section, .header{
                padding:2rem 3%;
            }
        }

        @media (max-width:768px){
            .privacy-policy h1{
                font-size: 4rem;
            }
            .header .logo{
                font-size: 2rem;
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
            .privacy-policy h1{
                font-size: 3.5rem;
            }
            .privacy-policy h2{
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include '(no_network).php'; ?>
    <?php include '(saudi_chatbot).php'; ?>
    <div class="header">
        <a href="home.php" class="logo">Aban’s Saudi Odyssey - Travel and Tourism</a>
        <nav class="navbar">
            <a href="home.php">Back to Home</a>
        </nav>
        <?php include '(language_switcher).php'; ?>
        <div id="menu-btn" class="fas fa-bars"></div>
    </div>
    <section class="privacy-policy">
        <h1>Privacy Policy</h1>
        <p>Your privacy is important to us at Aban’s Saudi Odyssey. This privacy policy explains how we collect, use, and protect your personal information when you explore destinations or book travel packages across the Kingdom of Saudi Arabia.</p>
        <h2>Information We Collect</h2>
        <p>We may collect personal information such as your name, email address, phone number, residential address, destination preferences, number of guests, and travel dates when you submit a booking request or inquiry form on our website.</p>
        <h2>How We Use Your Information</h2>
        <p>We use the information we collect to process your KSA tour bookings, respond to your travel inquiries, coordinate itinerary details, and improve our website services. We do not sell, rent, or share your personal information with third parties without your consent.</p>
        <h2>Data Security</h2>
        <p>We implement appropriate technical and organizational security measures within our database and booking systems to protect your personal information from unauthorized access, disclosure, alteration, or destruction.</p>
        <h2>Changes to This Privacy Policy</h2>
        <p>We may update this privacy policy from time to time to reflect changes in our tourism services or legal requirements. Any updates will be posted directly on this page with a revised effective date.</p>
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
    </script>
</body>
</html>