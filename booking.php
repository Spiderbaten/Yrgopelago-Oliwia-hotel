<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Stay | Calypso Clove</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,600&display=swap" rel="stylesheet">
</head>
<body class="booking-page">
    <section class="booking-property">
        <a class="booking-back" href="MainPage.php">← Back to resort</a>
        <p class="booking-label">ISLAND RESORT &amp; SPA</p>
        <h1><a href="MainPage.php">Calypso Clove</a></h1>
        <p>Seraya Island, Indian Ocean</p>
    </section>

    <div class="stay-bar">
        <div class="stay-bar-inner">
            <p class="stay-caption">Choose your stay dates</p>
            <button type="button" class="stay-control" data-edit="arrival">
                <span>Check-in</span><strong id="arrival-label">Sun, Jan 10, 2027</strong>
            </button>
            <button type="button" class="stay-control" data-edit="departure">
                <span>Check-out</span><strong id="departure-label">Sat, Jan 16, 2027</strong>
            </button>
        </div>
    </div>

    <main class="booking-main">
        <div class="booking-heading">
            <p class="booking-label">YOUR STAY</p>
            <h2>Find your room</h2>
        </div>
        <input class="rate-choice" type="radio" name="rate" id="rate-regular" checked>
        <input class="rate-choice" type="radio" name="rate" id="rate-package">
        <div class="rate-tabs">
            <label class="rate-tab" for="rate-regular">Regular Rates</label>
            <label class="rate-tab" for="rate-package">Deals &amp; Packages</label>
        </div>
        <p class="availability">3 room types available · Sample availability</p>
        <div class="booking-room-list">
            <article class="booking-room-card" data-nightly="50">
                <div class="room-gallery" data-images="bilder/room.jpg,bilder/room2.jpg">
                    <img src="bilder/room.jpg" alt="Budget room preview">
                    <button type="button" class="gallery-prev" aria-label="Previous budget room photo">‹</button>
                    <button type="button" class="gallery-next" aria-label="Next budget room photo">›</button>
                    <span class="gallery-count">1 / 2</span>
                </div>
                <div class="room-info">
                    <p class="booking-label">SINGLE ROOM</p>
                    <h3>Budget Room</h3>
                    <p>A cozy island retreat with everything you need for a comfortable stay.</p>
                    <p class="package-note">Stay &amp; Spa Package · Includes spa access with your room.</p>
                    <p class="room-detail">1 guest · Single bed</p>
                </div>
                <div class="room-price">
                    <strong class="nightly-price regular-price">50 credits</strong>
                    <strong class="nightly-price package-price">65 credits</strong><span>per night</span>
                    <button type="button" disabled>Select Room</button>
                </div>
            </article>
            <article class="booking-room-card" data-nightly="80">
                <div class="room-gallery" data-images="bilder/room2.jpg,bilder/room.jpg">
                    <img src="bilder/room2.jpg" alt="Standard room preview">
                    <button type="button" class="gallery-prev" aria-label="Previous standard room photo">‹</button>
                    <button type="button" class="gallery-next" aria-label="Next standard room photo">›</button>
                    <span class="gallery-count">1 / 2</span>
                </div>
                <div class="room-info">
                    <p class="booking-label">SINGLE ROOM</p>
                    <h3>Standard Room</h3>
                    <p>A relaxing retreat with a little more space to unwind after exploring the island.</p>
                    <p class="package-note">Stay &amp; Spa Package · Includes spa access with your room.</p>
                    <p class="room-detail">1 guest · Single bed</p>
                </div>
                <div class="room-price">
                    <strong class="nightly-price regular-price">80 credits</strong>
                    <strong class="nightly-price package-price">95 credits</strong><span>per night</span>
                    <button type="button" disabled>Select Room</button>
                </div>
            </article>
            <article class="booking-room-card" data-nightly="150">
                <div class="room-gallery" data-images="bilder/room2.jpg,bilder/room.jpg">
                    <img src="bilder/room2.jpg" alt="Luxury room preview">
                    <button type="button" class="gallery-prev" aria-label="Previous luxury room photo">‹</button>
                    <button type="button" class="gallery-next" aria-label="Next luxury room photo">›</button>
                    <span class="gallery-count">1 / 2</span>
                </div>
                <div class="room-info">
                    <p class="booking-label">SINGLE ROOM</p>
                    <h3>Luxury Room</h3>
                    <p>Our most elegant room, designed for a peaceful and indulgent island escape.</p>
                    <p class="package-note">Stay &amp; Spa Package · Includes spa access with your room.</p>
                    <p class="room-detail">1 guest · Single bed</p>
                </div>
                <div class="room-price">
                    <strong class="nightly-price regular-price">150 credits</strong>
                    <strong class="nightly-price package-price">170 credits</strong><span>per night</span>
                    <button type="button" disabled>Select Room</button>
                </div>
            </article>
        </div>
    </main>

    <dialog class="stay-dialog" id="stay-dialog" aria-labelledby="calendar-title">
        <form id="stay-form">
            <h2 id="calendar-title">Select stay dates</h2>
            <div class="calendar-selection">
                <button type="button" data-calendar-mode="arrival"><span>Check-in</span><strong id="draft-arrival"></strong></button>
                <button type="button" data-calendar-mode="departure"><span>Check-out</span><strong id="draft-departure"></strong></button>
            </div>
            <h3 class="calendar-month">January 2027</h3>
            <div class="calendar-weekdays" aria-hidden="true">
                <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
            <div class="calendar-days" id="calendar-days"></div>
            <p class="booking-note">Check-in at 15:00 · Check-out at 11:00</p>
            <p class="booking-note" id="stay-error" role="alert"></p>
            <div class="dialog-actions">
                <button type="button" id="cancel-stay">Cancel</button>
                <button type="submit">Save Details</button>
            </div>
        </form>
    </dialog>

    <footer class="booking-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <img src="bilder/logo/flower.png" alt="">
                <div><h2>Calypso Clove</h2><p>Island Resort &amp; Spa</p></div>
            </div>
            <nav class="footer-links" aria-label="Resort information">
                <div class="footer-column">
                    <h3>Our Resort</h3>
                    <a href="MainPage.php#about">About Us</a>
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
                    <h3>Media &amp; Responsibility</h3>
                    <a>Press Offices</a>
                    <a>Sustainability</a>
                </div>
            </nav>
        </div>
        <div class="footer-bottom">
            <p id="footer-contact">Seraya Island, Indian Ocean</p>
            <p>&copy; <?php echo date('Y'); ?> Calypso Clove. All rights reserved.</p>
        </div>
    </footer>
    <script src="booking.js"></script>
</body>
</html>
