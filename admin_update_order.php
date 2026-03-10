<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    exit("Access Denied");
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status']; // 'paid' หรือ 'failed'

    // ตรงนี้ครับ: เปลี่ยนจาก payment_status เป็น status ให้ตรงกับ Database ของคุณ
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    
    // เช็คก่อนว่า prepare สำเร็จไหมเพื่อป้องกัน Error
    if ($stmt) {
        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()) {
            // สำเร็จ: กลับมาที่ admin.php พร้อม tab=payments
            header("location: admin.php?tab=payments&status_updated=success");
        } else {
            echo "Error executing query: " . $stmt->error;
        }
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
} else {
    header("location: admin.php");
}
exit;
?>