<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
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
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="package.php">Package</a>
            <a href="book.php">Book</a>
        </nav>
        <?php include '(language_switcher).php'; ?>
        <div id="menu-btn" class="fas fa-bars"></div>
    </section>
    <div class="heading" style="background:url(images/Book-Now-Heading.png) no-repeat">
        <h1>Book Now</h1>
    </div>
    <section class="booking">
        <h1 class="heading-title">Book your trip to Saudi Arabia now!</h1>
    <form action="book_form.php" method="post" class="book-form">
        <div class="flex">
            <div class="inputBox">
                <span>Name:</span>
                <input type="text" placeholder="Enter your name..." name="name" required>
            </div>
            <div class="inputBox">
                <span>Email:</span>
                <input type="email" placeholder="Enter your email..." name="email" required>
            </div>
            <div class="inputBox">
                <span>Phone #:</span>
                <input type="tel" placeholder="Enter your number..." name="phone" required>
            </div>
            <div class="inputBox">
                <span>Your address:</span>
                <input type="text" placeholder="Enter your address..." name="address" required>
            </div>
            <div class="inputBox">
                <span>Where do you want to go in Saudi Arabia?</span>
                <select name="location" required>
                    <option value="" disabled selected>Select your KSA destination</option>
                    <option value="Qiddiya City">Qiddiya City</option>
                    <option value="Red Sea">Red Sea</option>
                    <option value="Mecca & Medina">Mecca &amp; Medina</option>
                    <option value="Al Ula">Al Ula</option>
                    <option value="Diriyah">Diriyah</option>
                    <option value="Riyadh">Riyadh</option>
                    <option value="Al Ahsa">Al Ahsa</option>
                    <option value="King Abdullah Economic City & Jeddah">King Abdullah Economic City &amp; Jeddah</option>
                    <option value="Riyadh (Arabian Desert)">Riyadh (Arabian Desert)</option>
                    <option value="Medina">Medina</option>
                    <option value="Abha">Abha</option>
                    <option value="Taif">Taif</option>
                </select>
            </div>
            <div class="inputBox">
                <span>Number of guests:</span>
                <input type="number" placeholder="No. of co-passengers..." name="guests" min="1" required>
            </div>
            <div class="inputBox">
                <span>Preferred airline:</span>
                <input type="hidden" name="airline" id="airlineInput" required>
                <div class="custom-select" id="airlineSelect" tabindex="0">
                    <div class="select-selected">
                        <span class="selected-text">Select your airline</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="select-items">
                        <div class="select-item" data-value="Saudia">
                            <img src="images/Saudia.png" alt="Saudia">
                            <span>Saudia (Saudi Arabian Airlines)</span>
                        </div>
                        <div class="select-item" data-value="Riyadh Air">
                            <img src="images/Riyadh Air.png" alt="Riyadh Air">
                            <span>Riyadh Air</span>
                        </div>
                        <div class="select-item" data-value="flynas">
                            <img src="images/Flynas.png" alt="flynas">
                            <span>flynas</span>
                        </div>
                        <div class="select-item" data-value="flyadeal">
                            <img src="images/flydeal.png" alt="flyadeal">
                            <span>flyadeal</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="inputBox">
                <span>Departure airport:</span>
                <select name="departure_airport" id="departureAirportSelect" required disabled>
                    <option value="" data-placeholder="true" disabled selected>Select an airline first</option>
                    <option value="" data-select-prompt="true" disabled hidden>Select departure airport</option>
                    <option value="King Abdulaziz" hidden>King Abdulaziz</option>
                    <option value="King Khalid" hidden>King Khalid</option>
                    <option value="King Fahd" hidden>King Fahd</option>
                    <option value="Prince Mohammed bin Abdulaziz" hidden>Prince Mohammed bin Abdulaziz</option>
                    <option value="Abha" hidden>Abha</option>
                    <option value="Dubai" hidden>Dubai</option>
                    <option value="Cairo" hidden>Cairo</option>
                    <option value="London Heathrow" hidden>London Heathrow</option>
                    <option value="John F. Kennedy" hidden>John F. Kennedy</option>
                    <option value="Chhatrapati Shivaji Maharaj" hidden>Chhatrapati Shivaji Maharaj</option>
                    <option value="Ninoy Aquino" hidden>Ninoy Aquino</option>
                    <option value="Soekarno-Hatta" hidden>Soekarno-Hatta</option>
                    <option value="Islamabad" hidden>Islamabad</option>
                    <option value="Allama Iqbal" hidden>Allama Iqbal</option>
                    <option value="Hazrat Shahjalal" hidden>Hazrat Shahjalal</option>
                    <option value="Suvarnabhumi" hidden>Suvarnabhumi</option>
                    <option value="Adolfo Suárez Madrid–Barajas" hidden>Adolfo Suárez Madrid–Barajas</option>
                    <option value="Kuala Lumpur" hidden>Kuala Lumpur</option>
                    <option value="Istanbul" hidden>Istanbul</option>
                    <option value="Addis Ababa Bole" hidden>Addis Ababa Bole</option>
                    <option value="Damascus" hidden>Damascus</option>
                </select>
            </div>
            <div class="inputBox">
                <span>When will you arrive to Saudi Arabia?</span>
                <input type="date" name="arrivals" required>
            </div>
            <div class="inputBox">
                <span>When will you leave from Saudi Arabia?</span>
                <input type="date" name="leaving" required>
            </div>
        </div>
        <input type="submit" value="Submit" class="btn" name="send">
    </form>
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
            const airlineInput = document.getElementById('airlineInput');
            const airportSelect = document.getElementById('departureAirportSelect');
            const airlineItems = document.querySelectorAll('#airlineSelect .select-item');
            const firstPrompt = airportSelect.querySelector('option[data-placeholder="true"]');
            const selectPrompt = airportSelect.querySelector('option[data-select-prompt="true"]');
            const airportOptions = Array.from(
                airportSelect.querySelectorAll('option[value]:not([value=""])')
            );

            const AIRPORTS_BY_AIRLINE = {
                'Saudia': [
                    'King Abdulaziz',
                    'King Khalid',
                    'King Fahd',
                    'Prince Mohammed bin Abdulaziz',
                    'Abha',
                    'Dubai',
                    'Cairo',
                    'London Heathrow',
                    'John F. Kennedy',
                    'Chhatrapati Shivaji Maharaj',
                    'Ninoy Aquino',
                    'Soekarno-Hatta',
                    'Islamabad',
                    'Allama Iqbal',
                    'Hazrat Shahjalal',
                    'Suvarnabhumi',
                    'Adolfo Suárez Madrid–Barajas',
                    'Kuala Lumpur',
                    'Istanbul',
                    'Addis Ababa Bole',
                    'Damascus'
                ],
                'Riyadh Air': [
                    'King Khalid',
                    'King Abdulaziz',
                    'King Fahd',
                    'Dubai',
                    'London Heathrow',
                    'Cairo',
                    'Istanbul'
                ],
                'flynas': [
                    'King Khalid',
                    'King Abdulaziz',
                    'King Fahd',
                    'Prince Mohammed bin Abdulaziz',
                    'Abha',
                    'Dubai',
                    'Cairo',
                    'Istanbul',
                    'Islamabad',
                    'Allama Iqbal',
                    'Hazrat Shahjalal',
                    'Kuala Lumpur'
                ],
                'flyadeal': [
                    'King Abdulaziz',
                    'King Khalid',
                    'King Fahd',
                    'Prince Mohammed bin Abdulaziz',
                    'Abha',
                    'Dubai',
                    'Cairo'
                ]
            };

            function loadDepartureAirports(airline) {
                const list = AIRPORTS_BY_AIRLINE[airline] || [];
                const allowed = new Set(list);

                firstPrompt.hidden = true;
                firstPrompt.selected = false;

                selectPrompt.hidden = false;
                selectPrompt.selected = true;
                airportSelect.value = '';

                airportOptions.forEach((opt) => {
                    const isMatch = allowed.has(opt.value);
                    opt.hidden = !isMatch;
                    opt.disabled = !isMatch;
                });

                airportSelect.disabled = allowed.size === 0;
            }

            airlineItems.forEach((item) => {
                item.addEventListener('click', () => {
                    const chosenAirline = item.getAttribute('data-value') || airlineInput.value;
                    if (chosenAirline) {
                        if (airlineInput) {
                            airlineInput.value = chosenAirline;
                        }
                        loadDepartureAirports(chosenAirline);
                    }
                });
            });

            if (airlineInput && airlineInput.value) {
                loadDepartureAirports(airlineInput.value);
            }
        })();
    </script>
</body>
</html>
