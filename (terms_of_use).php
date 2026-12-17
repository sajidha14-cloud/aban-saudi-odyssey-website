<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Use</title>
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
            padding-top: 2rem;
            padding-bottom: 2rem;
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

        .terms-of-use{
            max-width: 100rem;
            margin: 0 auto;
        }

        .terms-of-use h1{
            text-align: center;
            margin-bottom: 3rem;
            font-size: 6rem;
            text-transform: uppercase;
            color:var(--black);
        }

        .terms-of-use p{
            font-size: 1.6rem;
            color:var(--light-black);
            line-height: 2;
            margin-bottom: 2rem;
        }

        .terms-of-use ol{
            list-style-position: inside;
            margin-bottom: 2.5rem;
        }

        .terms-of-use ol li{
            font-size: 1.6rem;
            color:var(--light-black);
            line-height: 2;
            background: var(--light-bg);
            padding: 1.5rem 2rem;
            margin-bottom: 1.5rem;
            border-left: .4rem solid var(--main-color);
        }

        .terms-of-use ol li strong{
            color:var(--black);
            font-weight: 600;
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
            .terms-of-use h1{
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
            .terms-of-use h1{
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
        <div class="ksa-clock" id="ksaClock"></div>
        <nav class="navbar">
            <a href="home.php">Back to Home</a>
        </nav>
        <?php include '(language_switcher).php'; ?>
        <div id="menu-btn" class="fas fa-bars"></div>
    </section>
    <section class="terms-of-use">
        <h1>Terms of Use</h1>
        <p>Welcome to Aban’s Saudi Odyssey - Travel and Tourism. By accessing or using our website, you agree to comply with the following terms and conditions:</p>
        <ol>
            <li><strong>Acceptance of Terms:</strong> By using our website, you acknowledge that you have read, understood, and agree to be bound by these terms of use.</li>
            <li><strong>Intellectual Property:</strong> All content on this website, including text, images, graphics, logos, and videos, is the property of Aban’s Saudi Odyssey and is protected by copyright laws. You may not reproduce, distribute, or modify any content without our prior written consent.</li>
            <li><strong>User Conduct:</strong> You agree to use our website for lawful purposes only. You shall not engage in any activity that may disrupt or interfere with the functioning of the website or violate any applicable laws or regulations.</li>
            <li><strong>Disclaimer:</strong> The information provided on this website is for general informational purposes only. We do not guarantee the accuracy, completeness, or reliability of any content. Your use of the website is at your own risk.</li>
            <li><strong>Limitation of Liability:</strong> Aban’s Saudi Odyssey shall not be liable for any direct, indirect, incidental, consequential, or punitive damages arising from your use of the website or reliance on any information provided.</li>
            <li><strong>Changes to Terms:</strong> We reserve the right to modify or update these terms of use at any time without prior notice. It is your responsibility to review the terms periodically for any changes.</li>
            <li><strong>Governing Law:</strong> These terms of use shall be governed by and construed in accordance with the laws of Saudi Arabia. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts in Saudi Arabia.</li>
        </ol>
        <p>If you have any questions or concerns regarding these terms of use, please contact us at info@abansaudiodyssey.com.</p>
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