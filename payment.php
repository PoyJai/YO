<?php
require_once 'db_config.php';

// 1. รับ Order ID จาก URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// 2. คำนวณยอดเงินใหม่จากรายการสินค้า (SUM ราคาจากตาราง order_items)
// วิธีนี้แก้ปัญหา 'ยอดเป็น 0' ได้แน่นอน เพราะมันจะบวกเลขใหม่จากสินค้าที่ลูกค้าเลือก
$sum_query = mysqli_query($conn, "SELECT SUM(price) as real_total FROM order_items WHERE order_id = $order_id");
$sum_row = mysqli_fetch_assoc($sum_query);
$total = floatval($sum_row['real_total'] ?? 0);

// 3. ถ้า SUM แล้วยังเป็น 0 (อาจจะยังไม่มีข้อมูลใน order_items) ให้ดึงจาก URL เป็นทางเลือกสุดท้าย
if ($total <= 0) {
    $total = isset($_GET['total']) ? floatval($_GET['total']) : 0;
}

// 4. ดึงรายการสินค้ามาแสดงโชว์บนหน้าเว็บ
$items_query = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $order_id");

// 5. สร้าง QR Code แบบล็อคยอดเงิน (Dynamic QR)
$promptpay_id = "1629400028337"; 
$qr_amount = number_format($total, 2, '.', ''); // ทำทศนิยม 2 ตำแหน่ง ห้ามมี comma
$qr_url = "https://promptpay.io/$promptpay_id/$qr_amount.png";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ชำระเงิน #<?= $order_id ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr&display=swap" rel="stylesheet">
    <style>body { font-family: 'Mitr', sans-serif; }</style>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-md mx-auto bg-white rounded-3xl shadow-xl overflow-hidden border-2 border-black">
        <div class="p-6 bg-pink-400 text-white text-center">
            <h1 class="text-2xl font-black">ชำระเงินออเดอร์ #<?= $order_id ?></h1>
        </div>
        
        <div class="p-6">
            <div class="mb-6">
                <h2 class="font-bold text-gray-500 mb-2">รายการสินค้า:</h2>
                <?php while($item = mysqli_fetch_assoc($items_query)): ?>
                    <div class="flex justify-between text-sm mb-1">
                        <span>🎮 <?= htmlspecialchars($item['game_title']) ?></span>
                        <span class="font-bold">฿<?= number_format($item['price'], 2) ?></span>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="border-t-2 border-dashed border-gray-200 pt-4 mb-6 flex justify-between items-center">
                <span class="text-xl font-bold">ยอดสุทธิ:</span>
                <span class="text-3xl font-black text-pink-500">฿<?= number_format($total, 2) ?></span>
            </div>

            <div class="text-center mb-6">
                <p class="text-xs text-gray-400 mb-2 font-bold uppercase">สแกนเพื่อจ่าย (ยอดเงินล็อคอัตโนมัติ)</p>
                <img src="<?= $qr_url ?>" alt="PromptPay" class="w-64 h-64 mx-auto border-4 border-pink-100 rounded-2xl">
            </div>

            <form action="confirm_payment.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2 text-gray-600">แนบสลิปการโอนเงิน:</label>
                    <input type="file" name="slip" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pink-100 file:text-pink-500">
                </div>
                <button type="submit" class="w-full py-4 bg-black text-white font-black rounded-2xl shadow-[4px_4px_0px_#FFB4B4] active:translate-y-1 transition-all">แจ้งโอนเงิน 🚀</button>
            </form>
        </div>
    </div>
</body>
</html>