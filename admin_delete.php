<?php
session_start();
// ตรวจสอบว่าคุณใช้ไฟล์ไหนเชื่อมต่อฐานข้อมูล (แนะนำให้ใช้ db_config.php หรือ server.php ที่มีชื่อ DB 'toy')
require_once 'db_config.php'; 

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    exit("Access Denied");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // ตรวจสอบชื่อตัวแปรเชื่อมต่อ (ใน db_config.php ของคุณคือ $conn)
    $stmt = $conn->prepare("DELETE FROM games WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // ลบสำเร็จ ให้กลับไปที่หน้า admin.php (หรือ admin_panel.php ตามที่คุณใช้)
        header("location: admin.php?delete=success");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("location: admin.php");
}
exit;