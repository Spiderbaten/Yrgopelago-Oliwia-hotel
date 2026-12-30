<?php

declare(strict_types=1);

$pdo = new PDO('sqlite:' . __DIR__ .'/hotel.sqlite');

$pdo->exec("CREATE TABLE IF NOT EXISTS rooms (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        price INTEGER NOT NULL
    )
");

$pdo->exec("INSERT OR IGNORE INTO rooms (id, name, price)
    VALUES
        (1, 'Budget', 10),
        (2, 'Standard', 15),
        (3, 'Luxury', 20)
");

$pdo->exec("CREATE TABLE if not exists bookings(
        ID integer primary key,
        room_id integer not null,
        guest_name varchar(25) not null,
        arrival_time text not null,
        departure_time text not null,
        FOREIGN  key (room_id) REFERENCES  rooms(ID)
        ) 
");

$pdo->exec("CREATE Table if not exists features(
    id integer primary key,
    name text not null,
    category text not null,
    tier text not null, 
    price integer not null )
");

$pdo->exec("DELETE FROM features
    WHERE rowid NOT IN (
        SELECT MIN(rowid) FROM features GROUP BY id
    )
");

$pdo->exec("CREATE UNIQUE INDEX IF NOT EXISTS features_id_unique ON features(id)");

$pdo->exec("CREATE tABLE if not exists booking_features(
    booking_id integer not null,
    feature_id integer not null,
    primary key (booking_id, feature_id),
    FOREIGN key (booking_id) references bookings(ID),
    foreign key (feature_id) references features(ID)
)"); 

$pdo->exec("INSERT or ignore into features(ID, name, category, tier, price)
    values
        (1, 'pool', 'water', 'economy' , 2),
        (2, 'scuba diving', 'water' , 'basic', 5),
        (3, 'casino' , 'games' , 'superior' , 17),
        (4, 'TV' , 'media', 'basic' , 5),
        (5, 'bike' , 'experiences', 'enonomy' , 2),
        (6, 'guided tour of Seraya Island', 'experiences', 'basic' , 5),
        (7, 'all-inclusive spa' , 'experiences', 'premium' , 10)

");

$pdo->exec("UPDATE rooms set img = 'bilder/room3.jpg' where id =1;
    update rooms set img = 'bilder/room.jpg' where id = 2;
    update rooms set img = 'bilder/room-lyx.jpg' where id = 3;");

$pdo->exec("UPDATE rooms set roomText = 'A comfortable and cozy room with all the essentials for a relaxing stay.' where id =1;
UPDATE rooms set roomText = 'A simple and affordable room, perfect for guests looking for a comfortable place to rest.' where id =2;
UPDATE rooms set roomText = 'A spacious and elegant room with premium amenities, stylish décor, and extra comfort for a special stay.' where id =3;
");
$pdo->exec("UPDATE rooms SET package_price = 20 WHERE id = 1;
    UPDATE rooms SET package_price = 25 WHERE id = 2;
    UPDATE rooms SET package_price = 30 WHERE id = 3;");


