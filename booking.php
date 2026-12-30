<?php
require_once __DIR__ . '/database/db.php';

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

$tomorrow = date('Y-m-d', strtotime('+1 day'));

$arrive = $_GET['arrive'] ?? $tomorrow;
$depart = $_GET['depart'] ?? date('Y-m-d', strtotime('+8 days'));
$mode = $_GET['mode'] ?? 'arrive';

$month = $_GET['month'] ?? date('Y-m-01', strtotime($arrive));

$days = date('t', strtotime($month));
$start = date('w', strtotime($month));

$previous = date('Y-m-01', strtotime($month . ' -1 month'));
$next = date('Y-m-01', strtotime($month . ' +1 month'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Stay | Calypso Clove</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
</head>


<body class="booking-page">
    <section class="booking-property">
        <a class="booking-back" href="MainPage.php">← Back to resort</a>
        <p class="booking-label">ISLAND RESORT & SPA</p>
        <h1><a href="MainPage.php">Calypso Clove</a></h1>
        <p>Seraya Island, Indian Ocean</p>
    </section>

<div class="date-bar">
    <div class="date-bar-inner">
        <p class="date-caption">Choose your stay dates</p>
        <button class="date-button" type="button" onclick="openCalender('arrive')" >Check-in <?= $arrive ?> </button>
        <button class="date-button" type="button" onclick="openCalender('depart')" > Check-out <?= $depart ?> </button>
    </div>
</div>

<div class="calendar" id="calendar">
            <h3><?= date('F Y', strtotime($month)) ?></h3>


    <form class="months" method="GET">
        <button name="month" value="<?= $previous ?>">⬅ Previous</button>
        <button name="month" value="<?= $next ?>">Next ➡</button>
    </form>

    <div class="calendar-grid">

       <p>Mon</p>
        <p>Tue</p>
        <p>Wed</p>
        <p>Thu</p>
        <p>Fri</p>
        <p>Sat</p>
        <p>Sun</p>

        <?php  

         for ($i = 1; $i < $start; $i++): ?>
            <span></span>
        <?php endfor;

         for ($day = 1; $day <= $days; $day++) {

        $date = date('Y-m-d', strtotime($month . ' +' . ($day - 1) . ' days'));
        
        if ($date == $arrive || $date == $depart) {
            $class = 'selected';
        } elseif ($date > $arrive && $date < $depart) {
            $class = 'in-stay';
        } else {
            $class = '';
        }

        if ($mode == 'arrive') {
            $newArrive = $date;
            $newDepart = $depart;
            $newMode = 'depart';
        } else {
            $newArrive = $arrive;
            $newDepart = $date;
            $newMode = 'arrive';
        }

            if (($mode == 'arrive' && $date < $tomorrow) ||
                ($mode == 'depart' && $date <= $arrive)) {
                echo "<span class='disabled'>$day</span>";
            } else {
                echo "<a class='$class' href='?arrive=$newArrive&depart=$newDepart&mode=$newMode&month=$month#calendar'>$day</a>";
            }
            }
    ?>

    </div>

        <p class="checkin-time" >Check-in at 11:00 · Check-out at 15:00</p>

        <div class="calender-actions">
            <button type="button" id="cancel">Cancel</button>
            <button type="button" id="save">Save details</button>
        </div>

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
            <label class="rate-tab" for="rate-package">Deals & Packages</label>
        </div>
        <p class="availability"><?= count($rooms) ?> room types</p>

        <div class="booking-room-list">
            <?php foreach ($rooms as $room): ?>
                <article class="booking-room-card">
                    <div class="room-gallery">
                        <img src="<?= $room['img'] ?>" alt="Room preview">
                    </div>
                    <div class="room-info">
                        <p class="booking-label">1 GUEST · SINGLE ROOM</p>
                        <h3><?= $room['name'] ?> Room</h3>
                        
                        <p><?= $room['roomText'] ?></p>
                        <p class="package-note">Stay & Spa Package · Includes spa access with your room.</p>
                    </div>
                    <div class="room-price">
                        <strong class="nightly-price regular-price"><?= $room['price'] ?> credits</strong>
                        <strong class="nightly-price package-price"><?= $room['package_price'] ?> credits</strong>
                        <span>per night</span>
                        <button type="button" disabled>Select Room</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>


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
