<?php
require_once __DIR__ . '/database/db.php';

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

//defalut värden
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$arrive = $tomorrow;
$depart = date('Y-m-d', strtotime('+8 days'));
$mode = 'arrive';

if (isset($_GET['arrive']) && strtotime($_GET['arrive'])) {
    $arrive = date('Y-m-d', strtotime($_GET['arrive']));
}
if (isset($_GET['depart']) && strtotime($_GET['depart'])) {
    $depart = date('Y-m-d', strtotime($_GET['depart']));
}
if (isset($_GET['mode']) && $_GET['mode'] == 'depart') {
    $mode = 'depart';
}

if ($mode == 'arrive') {
    $picked = $arrive;
} else {
    $picked = $depart;
}
if (isset($_GET['picked']) && strtotime($_GET['picked'])) {
    $picked = date('Y-m-d', strtotime($_GET['picked']));
}

$saveArrive = $arrive;
$saveDepart = $depart;
if ($mode == 'arrive') {
    $saveArrive = $picked;
} else {
    $saveDepart = $picked;
}
if ($saveDepart <= $saveArrive) {
    $saveDepart = date('Y-m-d', strtotime($saveArrive . ' +1 day'));
}

$month = date('Y-m-01', strtotime($picked));
if (isset($_GET['month']) && strtotime($_GET['month'])) {
    $month = date('Y-m-01', strtotime($_GET['month']));
}

$days = date('t', strtotime($month));
$start = date('N', strtotime($month));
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
            <a class="date-button" href="?mode=arrive&arrive=<?= $arrive ?>&depart=<?= $depart ?>#calendar">Check-in <?= $arrive ?></a>
            <a class="date-button" href="?mode=depart&arrive=<?= $arrive ?>&depart=<?= $depart ?>#calendar">Check-out <?= $depart ?></a>
        </div>
    </div>

<div class="calendar" id="calendar"
    <?php if (isset($_GET['mode'])): ?>
        style="display:block"
    <?php endif; ?>

        <h3><?= date('F Y', strtotime($month)) ?></h3>

        <form class="months" method="GET" action="#calendar">
            <input type="hidden" name="arrive" value="<?= $arrive ?>">
            <input type="hidden" name="depart" value="<?= $depart ?>">
            <input type="hidden" name="mode" value="<?= $mode ?>">
            <input type="hidden" name="picked" value="<?= $picked ?>">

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

            <?php for ($i = 1; $i < $start; $i++): ?>
                <span></span>
            <?php endfor; 

            for ($day = 1; $day <= $days; $day++) :
                $date = date('Y-m-d', strtotime($month . ' +' . ($day - 1) . ' days'));

                $class = '';
                if ($date == $saveArrive || $date == $saveDepart) {
                    $class = 'selected';
                } elseif ($date > $saveArrive && $date < $saveDepart) {
                    $class = 'in-stay';
                }

                if (($mode == 'arrive' && $date < $tomorrow) || ($mode == 'depart' && $date <= $arrive)): ?>
                    <span class="disabled <?= $class ?>"><?= $day ?></span>
                <?php else: ?>
                    <a class="<?= $class ?>" href="?mode=<?= $mode ?>&arrive=<?= $arrive ?>&depart=<?= $depart ?>&picked=<?= $date ?>&month=<?= $month ?>#calendar"><?= $day ?></a>
                <?php endif; 
             endfor; ?>
        </div>

        <p class="checkin-time">Check-in at 11:00 · Check-out at 15:00</p>

        <div class="calender-actions">
            <a href="?arrive=<?= $arrive ?>&depart=<?= $depart ?>">Cancel</a>
            <a href="?arrive=<?= $saveArrive ?>&depart=<?= $saveDepart ?>">Save details</a>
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

    <?php require('footer.php') ?>
</body>
</html>