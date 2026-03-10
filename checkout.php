<?php
session_start();
require_once 'db_config.php'; 

// ป้องกัน Error Undefined index
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$user_id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;
$username = isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"]) : "Guest";

$default_email = "";
$default_phone = "";

// ดึงข้อมูลเดิมมาใส่ในช่องกรอก (ถ้ามี)
if ($is_logged_in && $user_id !== null) {
    $sql = "SELECT email, phone FROM users WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($user = $res->fetch_assoc()) {
            $default_email = $user['email'] ?? "";
            $default_phone = $user['phone'] ?? "";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ชำระเงิน | YoToy ✨</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Mitr', sans-serif; background-color: #FDFBFA; }
        /* ปรับช่องกรอกให้เห็นขอบชัดเจน 100% */
        .input-box {
            background-color: #ffffff !important;
            border: 2px solid #D1D5DB !important; /* ขอบเทาเข้มขึ้น */
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            width: 100%;
            transition: all 0.2s;
            color: #1F2937;
        }
        .input-box:focus {
            border-color: #FFB4B4 !important;
            background-color: #FFF9F9 !important;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 180, 180, 0.3);
        }
        .label-text {
            display: block;
            font-weight: 600;
            color: #4B5563;
            margin-bottom: 0.5rem;
            margin-left: 0.5rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="pb-20">

    <nav class="bg-white shadow-md p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-3xl font-black text-pink-400">YoToy</a>
            <div class="flex items-center gap-2">
                <span class="text-gray-500">สวัสดี, <b><?= $username ?></b></span>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-6xl">
        <form id="order-form" class="flex flex-col lg:flex-row gap-8">
            
            <div class="flex-1 bg-white p-8 rounded-[2.5rem] shadow-lg border border-gray-100">
                <h2 class="text-2xl font-black mb-6 text-gray-700">1. ข้อมูลการจัดส่ง 🚚</h2>
                
                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="label-text">ชื่อ-นามสกุล ผู้รับ</label>
                            <input type="text" name="name" required class="input-box" placeholder="ระบุชื่อจริง-นามสกุล">
                        </div>
                        <div>
                            <label class="label-text">อีเมลติดต่อ</label>
                            <input type="email" name="email" value="<?= $default_email ?>" required class="input-box" placeholder="example@mail.com">
                        </div>
                    </div>

                    <div>
                        <label class="label-text">ที่อยู่จัดส่ง (บ้านเลขที่/ซอย/ถนน)</label>
                        <textarea name="address" rows="3" required class="input-box" placeholder="ระบุที่อยู่ให้ชัดเจนเพื่อความรวดเร็วในการส่ง"></textarea>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label class="label-text">จังหวัด</label>
                            <input type="text" name="province" required class="input-box" placeholder="จังหวัด">
                        </div>
                        <div>
                            <label class="label-text">รหัสไปรษณีย์</label>
                            <input type="text" name="zipcode" required class="input-box" placeholder="10xxx">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="label-text">เบอร์โทรศัพท์</label>
                            <input type="text" name="phone" value="<?= $default_phone ?>" required class="input-box" placeholder="08xxxxxxxx">
                        </div>
                    </div>
                </div>

                <h2 class="text-2xl font-black mt-10 mb-6 text-gray-700">2. เลือกวิธีชำระเงิน 💳</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-center p-5 border-2 border-gray-200 rounded-2xl cursor-pointer hover:bg-pink-50 transition has-[:checked]:border-pink-400 has-[:checked]:bg-pink-50">
                        <input type="radio" name="payment_method" value="promptpay" class="w-6 h-6 accent-pink-400" checked>
                        <span class="ml-3 font-bold text-gray-700">พร้อมเพย์ (QR Code)</span>
                    </label>
                    <label class="flex items-center p-5 border-2 border-gray-200 rounded-2xl cursor-pointer hover:bg-blue-50 transition has-[:checked]:border-blue-400 has-[:checked]:bg-blue-50">
                        <input type="radio" name="payment_method" value="cod" class="w-6 h-6 accent-blue-400">
                        <span class="ml-3 font-bold text-gray-700">เก็บเงินปลายทาง</span>
                    </label>
                </div>
            </div>

            <div class="lg:w-[400px]">
                <div class="bg-white p-8 rounded-[3rem] shadow-xl border-2 border-pink-100 sticky top-24">
                    <h3 class="text-xl font-black mb-6 text-center text-gray-700">สรุปการสั่งซื้อ 🍬</h3>
                    
                    <div id="item-list" class="space-y-4 mb-6 max-h-72 overflow-y-auto pr-2">
                        </div>

                    <div class="border-t-2 border-dashed pt-5 space-y-3">
                        <div class="flex justify-between font-bold text-gray-400">
                            <span>ราคารวม:</span>
                            <span id="total-price-display">฿0.00</span>
                        </div>
                        <div class="flex justify-between text-2xl font-black text-pink-400 pt-2">
                            <span>ยอดสุทธิ:</span>
                            <span id="grand-total-display">฿0.00</span>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="w-full mt-8 py-5 bg-pink-400 text-white font-black text-2xl rounded-2xl shadow-[0_6px_0_0_#e8a3a3] hover:translate-y-1 hover:shadow-none transition-all active:scale-95">
                        ยืนยันสั่งซื้อ 🚀
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>
    const CART_KEY = 'yotoy_cart_system';

    // 1. ดึงข้อมูลสินค้าจาก LocalStorage
    function renderSummary() {
        const cart = JSON.parse(localStorage.getItem(CART_KEY)) || [];
        const list = document.getElementById('item-list');
        let total = 0;
        list.innerHTML = '';

        if (cart.length === 0) {
            list.innerHTML = '<p class="text-center text-gray-400">ตะกร้าว่างเปล่า...</p>';
            document.getElementById('submit-btn').disabled = true;
            return;
        }

        cart.forEach(item => {
            const price = parseFloat(item.price) || 0;
            const qty = parseInt(item.quantity) || 1;
            total += (price * qty);
            list.innerHTML += `
                <div class="flex justify-between items-center text-sm border-b border-gray-50 pb-2">
                    <div class="flex items-center gap-2">
                        <img src="${item.image}" class="w-10 h-10 object-cover rounded-lg shadow-sm">
                        <span class="font-bold text-gray-600 truncate w-32 uppercase">${item.title}</span>
                    </div>
                    <span class="font-black text-pink-400 px-2">x${qty}</span>
                </div>`;
        });

        const formatted = '฿' + total.toLocaleString(undefined, {minimumFractionDigits: 2});
        document.getElementById('total-price-display').textContent = formatted;
        document.getElementById('grand-total-display').textContent = formatted;
    }

    // 2. ส่งข้อมูลแบบ Force Path (บังคับหาไฟล์ให้เจอ)
    document.getElementById('order-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const cart = JSON.parse(localStorage.getItem(CART_KEY)) || [];
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData.entries());

        // คำนวณยอดเงิน
        const totalPrice = parseFloat(document.getElementById('grand-total-display').textContent.replace(/[^\d.-]/g, ''));

        btn.disabled = true;
        btn.innerHTML = "กำลังประมวลผล... ⏳";

        // สร้าง URL แบบเต็มเพื่อป้องกัน 404
        const currentFolder = window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/') + 1);
        const targetUrl = window.location.origin + '/yaypaiy-main/process_order.php';

        try {
            const response = await fetch(targetUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...data, total_price: totalPrice, cart: cart })
            });

            if (!response.ok) {
                throw new Error(`หาไฟล์ไม่พบที่: ${targetUrl} (Status: ${response.status})`);
            }

            const result = await response.json();

            if (result.success) {
                localStorage.removeItem(CART_KEY);
                if (data.payment_method === 'promptpay') {
                    // ไปหน้าชำระเงิน
                    window.location.href = 'payment.php?order_id=' + result.order_id;
                } else {
                    Swal.fire('สำเร็จ!', 'สั่งซื้อแบบเก็บเงินปลายทางเรียบร้อย', 'success')
                        .then(() => window.location.href = 'index.php');
                }
            } else {
                throw new Error(result.message || "เกิดข้อผิดพลาดในการบันทึก");
            }

        } catch (err) {
            console.error("Error Details:", err);
            Swal.fire({
                icon: 'error',
                title: 'ไม่พบไฟล์ประมวลผล!',
                text: 'Browser พยายามไปที่: ' + targetUrl + ' แต่ไม่พบไฟล์ กรุณาตรวจสอบชื่อไฟล์ในโฟลเดอร์ครับ',
                confirmButtonColor: '#FFB4B4'
            });
            btn.disabled = false;
            btn.innerHTML = "ยืนยันสั่งซื้อ 🚀";
        }
    });

    document.addEventListener('DOMContentLoaded', renderSummary);
    </script>
</body>
</html>