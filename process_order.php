<?php
header('Content-Type: application/json');
require_once 'db_config.php';

// 1. รับข้อมูล JSON จากหน้า Checkout
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง']);
    exit;
}

// 2. ดึงค่าจากตัวแปร (ต้องมี total_price ที่ส่งมาจาก JavaScript)
$username = mysqli_real_escape_string($conn, $data['username'] ?? '');
$fullname = mysqli_real_escape_string($conn, $data['name'] ?? ''); // ตาม name ใน form
$email = mysqli_real_escape_string($conn, $data['email'] ?? '');
$phone = mysqli_real_escape_string($conn, $data['phone'] ?? '');
$address = mysqli_real_escape_string($conn, $data['address'] ?? '');

// 🚩 จุดสำคัญ: รับค่ายอดรวมที่คำนวณจากหน้าเว็บ
$total_price = isset($data['total_price']) ? floatval($data['total_price']) : 0;
$cart = $data['cart'] ?? [];

// 3. บันทึกลงตาราง orders (ใส่ $total_price ลงไปด้วย)
$sql_order = "INSERT INTO orders (username, fullname, email, address, phone, total_price, status) 
              VALUES ('$username', '$fullname', '$email', '$address', '$phone', $total_price, 'pending')";

if (mysqli_query($conn, $sql_order)) {
    $order_id = mysqli_insert_id($conn);

    // 4. บันทึกรายการสินค้าลงตาราง order_items
    foreach ($cart as $item) {
        $game_id = intval($item['id']);
        $game_title = mysqli_real_escape_string($conn, $item['title']);
        $price = floatval($item['price']);
        
        $sql_item = "INSERT INTO order_items (order_id, game_id, game_title, price) 
                     VALUES ($order_id, $game_id, '$game_title', $price)";
        mysqli_query($conn, $sql_item);
    }

    echo json_encode(['success' => true, 'order_id' => $order_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'บันทึกข้อมูลล้มเหลว: ' . mysqli_error($conn)]);
}
?>