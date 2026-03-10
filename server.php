<?php
    $servername = "localhost";
    $username_db = "root";
    $password_db = "";

    // 1. เชื่อมต่อฐานข้อมูลสมาชิก (ตรวจสอบชื่อ DB ในเครื่องคุณด้วยว่าชื่อ register_db หรือ toy_user)
    $conn = mysqli_connect($servername, $username_db, $password_db, "toy_user");

    // 2. เชื่อมต่อฐานข้อมูลสินค้า (สำคัญมาก: แก้ Error $conn_games)
    $conn_games = mysqli_connect($servername, $username_db, $password_db, "aesthetic_games_db");

    // ตรวจสอบการเชื่อมต่อ
    if (!$conn || !$conn_games) {
        die("Connection failed: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");
    mysqli_set_charset($conn_games, "utf8mb4");
?>