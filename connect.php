<?php

$connect = false;


for ($i = 0; $i < 10; $i++) {
    $connect = mysqli_connect("db", "db_user", "user_password", "my_web_db");
    if ($connect) break;
    sleep(2);
}

if (!$connect) {
    die("Connection Failed: " . mysqli_connect_error());
}


$init_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);";

$init_notes = "CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    note TEXT NOT NULL
);";

mysqli_query($connect, $init_users);
mysqli_query($connect, $init_notes);

?>