<?php
require_once __DIR__ . '/database/db.php';

$features = $pdo->query("SELECT * FROM features")->fetchAll(PDO::FETCH_ASSOC);
$roomId = 0;
if (isset($_GET['room'])) {
    $roomId = (int) $_GET['room'];
}
$stmt = $pdo->prepare('select * from rooms where ID = :id');
$stmt-> execute([':id' => $roomId]);
$room =$stmt->fetch(PDO::FETCH_ASSOC);


$arrive = '2027-01-01';
$depart = '2027-01-02';

if (isset($_GET['arrive'])) {
    $arrive = $_GET['arrive'];
}

if (isset($_GET['depart'])) {
    $depart = $_GET['depart'];
}

$nights = round((strtotime($depart) - strtotime($arrive)) / 86400);


$rate = 'regular';
if(isset($_GET['rate']) && $_GET['rate'] == 'package'){
    $rate = $_GET['rate'] ;
} 
if ($rate == 'package') {
    $total = $room['package_price'] * $nights;
} else {
    $total = $room['price'] * $nights;
}

$chosen = [];
if(isset($_POST['features'])){
    $chosen = $_POST['features'];
};
foreach($features as $feature){
    if(in_array($feature['id'], $chosen)){
    $total = $total + $feature['price'];
    }}

$keep = 'room=' . $roomId . '&rate=' . $rate;