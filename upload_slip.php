<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['slip_image'])) {
    $order_id = (int)$_POST['order_id'];
    $target_dir = "uploads/slips/";
    
    // สร้างโฟลเดอร์ถ้ายังไม่มี
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_ext = pathinfo($_FILES["slip_image"]["name"], PATHINFO_EXTENSION);
    $new_filename = "slip_" . $order_id . "_" . time() . "." . $file_ext;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["slip_image"]["tmp_name"], $target_file)) {
        // อัปเดตสถานะเป็น 'paid' และเก็บชื่อไฟล์สลิป
        $conn->query("UPDATE orders SET payment_status = 'paid', slip_url = '$new_filename' WHERE id = $order_id");
        
        echo "<script>
                alert('ส่งสลิปเรียบร้อย! ระบบกำลังตรวจสอบครับ');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ";
    }
}
?>