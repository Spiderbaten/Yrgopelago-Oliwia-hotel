<?php 
require_once __DIR__ . '/database/db.php';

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