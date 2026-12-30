<?php

require_once __DIR__ . '/booking-logic.php';
require_once __DIR__ . '/calender-logic.php';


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
        <a class="booking-back" href="booking.php">← Back </a>
        <p class="booking-label">ISLAND RESORT & SPA</p>
        <h1><a href="booking.php">Calypso Clove</a></h1>
        <p>Seraya Island, Indian Ocean</p>
    </section>

    <div class="date-bar">
        <div class="date-bar-inner">
            <p class="date-caption">Choose your stay dates</p>
            <a class="date-button" href="?<?= $keep ?>&mode=arrive&arrive=<?= $arrive ?>&depart=<?= $depart ?>#calendar">Check-in <?= $arrive ?></a>
            <a class="date-button" href="?<?= $keep ?>&mode=depart&arrive=<?= $arrive ?>&depart=<?= $depart ?>#calendar">Check-out <?= $depart ?></a>
        </div>
    </div>

<div class="calendar" id="calendar"
    <?php if (isset($_GET['mode'])): ?>
        style="display:block"
    <?php endif; ?>
>
        <h3><?= date('F Y', strtotime($month)) ?></h3>

        <form class="months" method="GET" action="#calendar">
            <input type="hidden" name="arrive" value="<?= $arrive ?>">
            <input type="hidden" name="depart" value="<?= $depart ?>">
            <input type="hidden" name="mode" value="<?= $mode ?>">
            <input type="hidden" name="picked" value="<?= $picked ?>">
            <input type="hidden" name="room" value="<?= $roomId ?>">
            <input type="hidden" name="rate" value="<?= $rate ?>">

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

                if (($mode == 'arrive' && $date < $tomorrow) || ($mode == 'depart' && $date < $arrive)): ?>
                    <span class="disabled <?= $class ?>"><?= $day ?></span>
                <?php else: ?>
                    <a class="<?= $class ?>" href="?<?= $keep ?>mode=<?= $mode ?>&arrive=<?= $arrive ?>&depart=<?= $depart ?>&picked=<?= $date ?>&month=<?= $month ?>#calendar"><?= $day ?></a>
                <?php endif; 
             endfor; ?>
        </div>

        <p class="checkin-time">Check-in at 11:00 · Check-out at 15:00</p>

        <div class="calender-actions">
            <a href="?<?= $keep ?>&arrive=<?= $arrive ?>&depart=<?= $depart ?>">Cancel</a>
            <a href="?<?= $keep ?>&arrive=<?= $saveArrive ?>&depart=<?= $saveDepart ?>">Save details</a>
        </div>
</div>


<form method="post" class="guest-form">
    <h2><?= htmlspecialchars($room['name']) ?> room</h2>
    <p>Check-in <?= $arrive ?> at 15:00<br>Check-out <?= $depart ?> at 11:00</p>

    <h3>Features</h3>
    <?php foreach ($features as $feature): ?>
        <label class="feature">
            <input type="checkbox" name="features[]" value="<?= htmlspecialchars($feature['id']) ?>"
                <?php if (in_array($feature['id'], $chosen)): ?>checked<?php endif; ?>>
            <?= htmlspecialchars($feature['name']) ?>
            <span><?= htmlspecialchars($feature['price']) ?> credits</span>
        </label>
    <?php endforeach; ?>

    <h3>Your details</h3>
    <label>First name <input type="text" name="first_name" required></label>
    <label>Last name <input type="text" name="last_name" required></label>
    <label>Phone number <input type="tel" name="phone" required></label>
    <label>Email <input type="email" name="email" required></label>

    <p class="total">Total: <?= $total ?> credits</p>
    <button type="submit" name="price" formnovalidate>Show price</button>
    <button type="submit" name="book">Book</button>
</form>

    <?php require('footer.php') ?>
</body>
</html>