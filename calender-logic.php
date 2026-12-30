<?php 
require_once __DIR__ . '/database/db.php';

$minDate = '2027-01-01';
$maxDate = '2027-01-31';

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$arrive = '2027-01-01';
$depart = '2027-01-02';
$mode = 'arrive';

if (isset($_GET['arrive'])) {
    $date = $_GET['arrive'];

    if ($date >= $minDate && $date <= $maxDate) {
        $arrive = $date;
    }
}
if (isset($_GET['depart'])) {
    $date = $_GET['depart'];

    if ($date >= $minDate && $date <= $maxDate) {
        $depart = $date;
    }
}

if (isset($_GET['mode']) && $_GET['mode'] == 'depart') {
    $mode = 'depart';
}

if ($mode === 'arrive') {
    $picked = $arrive;
} else {
    $picked = $depart;
}

if (isset($_GET['picked'])) {
    $date = $_GET['picked'];

    if ($date >= $minDate && $date <= $maxDate) {
        $picked = $date;
    }
}
$saveArrive = $arrive;
$saveDepart = $depart;

if ($mode == 'arrive') {
    $saveArrive = $picked;
} else {
    $saveDepart = $picked;
}

if ($saveDepart <= $saveArrive) {
    $nextDay = date('Y-m-d', strtotime($saveArrive . ' +1 day'));

    if ($nextDay <= $maxDate) {
        $saveDepart = $nextDay;
    }
}

$month = '2027-01-01';

$days = 31;
$start = date('N', strtotime($month));

$minDate = '2027-01-01';
$maxDate = '2027-01-31';
?>