


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calypso Clove</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="logo-conteiner" >
        <img src="bilder/logo/flower.png" alt="">
        <div class="logo-text-conteiner" >
            <h1>Calypso Clove</h1>
            <p>ISLAND RESORT & SPA</p>
        </div>
    </div>
    <nav class="main-menu" aria-label="Main navigation">
        <a class="hover-underline" href="#rooms">Rooms</a>
        <a class="hover-underline" href="#restaurants">Restaurants &amp; Bars</a>
        <a class="hover-underline" href="#spa">Spa</a>
        <a class="hover-underline" href="#experiences">Experiences</a>
        <a class="hover-underline" href="#about">About</a>
        <span class="book-button" aria-disabled="true">Book Now <span aria-hidden="true">→</span></span>
    </nav>
</header>

<video autoplay muted loop playsinline>
    <source src="bilder/hero2.mp4" type="video/mp4">
</video>

<section class="section1" id="about">
        <h2>Calypso Clove </h2>
        <p>Hidden among the sparkling turquoise waters of the Indian Ocean, Seraya Island is a sanctuary where time slows down and paradise comes to life. From breathtaking ocean views and pristine white-sand beaches to exquisite dining and secluded luxury villas, every moment is designed to be unforgettable. Let the gentle island breeze guide you into a world of pure relaxation, timeless elegance and extraordinary experiences. Your escape to paradise begins at Calypso Clove.</p>
</section>

<section class="rooms-section" id="rooms">
    <a class="rooms-section-a" href="">
        <img src="bilder/room2.jpg" alt="">
        <div class="rooms-section-text" >
            <h1>Rooms & Suits</h1>
            <p class="hover-underline">DISCOVER ALL</p>
        </div>

    </a>
</section>

<section class="dining-section" id="restaurants">
    <h2>Restaurants & Bars</h2>
    <div class="dining-cards">
        <a class="dining-card" href="">
            <img src="bilder/restutangt1.jpg" alt="Resort restaurant">
            <h3>Seraya Table</h3>
            <p>Settle in for leisurely meals inspired by the island. Enjoy the relaxed atmosphere and make time to savor every course.</p>
            <span class="section-button hover-underline" aria-disabled="true">Discover</span>
        </a>
        <a class="dining-card" href="">
            <img src="bilder/bar.webp" alt="Resort bar">
            <h3>Clove Lounge</h3>
            <p>Unwind over drinks in a comfortable lounge setting. It is an inviting place to end the day and enjoy a quiet evening.</p>
            <span class="section-button hover-underline" aria-disabled="true">Discover</span>
        </a>
        <a class="dining-card" href="">
            <img src="bilder/bar-beach.jpg" alt="Beach bar">
            <h3>Drift Beach Bar</h3>
            <p>Take in the coast with a refreshing drink by the beach. Sit back, feel the ocean breeze and watch the island sunset.</p>
            <span class="section-button hover-underline" aria-disabled="true">Discover</span>
        </a>
    </div>
</section>

<section class="spa-section" id="spa">
    <img src="bilder/spa.png" alt="Calypso Clove spa">
    <div class="spa-text">
        <h2>A Journey to Pure Serenity</h2>

        <p>Discover a world of tranquillity at the Calypso Clove Spa, where ancient island traditions meet the art of modern wellness. Surrounded by lush tropical gardens, soothing ocean breezes and the gentle sounds of nature, our sanctuary invites you to leave the outside world behind. Indulge in rejuvenating massages, luxurious body treatments and restorative rituals inspired by the natural beauty of Seraya Island.</p>
  
        <p class="hover-underline">DISCOVER ALL</p>
    </div>
</section>

<section class="exp-section" id="experiences">
        <a class="rooms-section-a" href="">
        <img src="bilder/exp1.png" alt="">
        <div class="rooms-section-text" >
            <h1>Exclusive Offers</h1>
            <p class="hover-underline">DISCOVER ALL</p>
        </div>

    </a>

        <a class="rooms-section-a" href="">
        <img src="bilder/casino.png" alt="">
        <div class="rooms-section-text" >
            <h1>Experiences</h1>
            <p class="hover-underline">DISCOVER ALL</p>
        </div>

    </a>

</section>

<footer >
    <div class="footer-content">
        <div class="footer-brand">
            <img src="bilder/logo/flower.png" alt="">
            <div>
                <h2>Calypso Clove</h2>
                <p>Island Resort & Spa</p>
            </div>
        </div>
        <nav class="footer-links" aria-label="Resort information">
            <div class="footer-column">
                <h3>Our Resort</h3>
                <a href="#about">About Us</a>
                <a href="#footer-contact">Contact Us</a>
            </div>
            <div class="footer-column">
                <h3>Guest Information</h3>
                <a>Accessibility</a>
                <a>Frequently Asked Questions</a>
            </div>
            <div class="footer-column">
                <h3>Policies</h3>
                <a>Legal</a>
                <a>Privacy Policy</a>
            </div>
            <div class="footer-column">
                <h3>Media & Responsibility</h3>
                <a>Press Offices</a>
                <a>Sustainability</a>
            </div>
        </nav>
    </div>
    <div class="footer-bottom">
        <p id="footer-contact">Seraya Island, Indian Ocean</p>
        <p>© <?php echo date('Y'); ?> Calypso Clove. All rights reserved.</p>
    </div>
</footer>

    <script src="javascript.js"></script>
</body>
</html>
