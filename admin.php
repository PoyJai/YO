<?php
session_start();
require_once 'db_config.php'; 

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    header("location: index.php"); exit;
}

// 2. ตั้งค่า Tab
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'games';

// 3. ระบบแบ่งหน้า
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 4. ดึงข้อมูลตาม Tab
if ($tab === 'users') {
    $total_res = $conn->query("SELECT COUNT(*) as total FROM users");
    $total_row = $total_res->fetch_assoc()['total'];
    $data_result = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT $offset, $limit");
// ส่วนของ tab payments ใน admin.php
} elseif ($tab === 'payments') {
    // ตรวจสอบว่าชื่อตารางคือ orders (มี s)
    $total_res = $conn->query("SELECT COUNT(*) as total FROM orders");
    
    if (!$total_res) {
        die("Query Failed: " . $conn->error); // ถ้ายัง Error จะบอกสาเหตุที่แท้จริงออกมา
    }
    
    $total_row = $total_res->fetch_assoc()['total'];
    $data_result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT $offset, $limit");
} elseif ($tab === 'contacts') {
    // แก้ไข: ดึงข้อมูลจากตาราง contacts จริงๆ (ไม่ใช่ไปดึง orders)
    $total_res = $conn->query("SELECT COUNT(*) as total FROM contacts");
    $total_row = ($total_res) ? $total_res->fetch_assoc()['total'] : 0;
    $data_result = $conn->query("SELECT * FROM contacts ORDER BY id DESC LIMIT $offset, $limit");
} else {
    // Default: สินค้า (games)
    $total_res = $conn->query("SELECT COUNT(*) as total FROM games");
    $total_row = $total_res->fetch_assoc()['total'];
    $data_result = $conn->query("SELECT * FROM games ORDER BY id DESC LIMIT $offset, $limit");
}

if (!$data_result) {
    die("Database Error: " . $conn->error);
}

$total_pages = ceil($total_row / $limit);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>YoToy Admin System ✨</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {font-family: 'Mitr', sans-serif;
            background-image: url('https://gundam-official.com/media/2_FREEDOM_414b8262a7/2_FREEDOM_414b8262a7.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;}
        .neo-card { background: white; border-radius: 2.5rem; border: 4px solid #f3f4f6; transition: all 0.3s ease; }
        .nav-tab.active { background-color: #FFB4B4; color: white; box-shadow: 0 10px 20px rgba(255, 180, 180, 0.3); }
        .toy-btn { transition: all 0.2s; }
        .toy-btn:active { transform: scale(0.95); }
    </style>
</head>
<body class="pb-20">

    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b-2 border-pink-50 mb-10">
        <div class="container mx-auto px-6 py-5 flex justify-between items-center">
            <div class="text-3xl font-black italic tracking-tighter text-pink-400">YOTOY <span class="text-gray-300 font-light">ADMIN</span></div>
            <nav class="flex gap-2">
                <a href="?tab=games" class="nav-tab px-6 py-2 rounded-2xl font-bold <?= $tab == 'games' ? 'active' : 'text-gray-400 hover:text-pink-400' ?>">📦 สินค้า</a>
                <a href="?tab=payments" class="nav-tab px-6 py-2 rounded-2xl font-bold <?= $tab == 'payments' ? 'active' : 'text-gray-400 hover:text-pink-400' ?>">💰 ออเดอร์ (<?= $tab == 'payments' ? $total_row : '' ?>)</a>
                <a href="?tab=contacts" class="nav-tab px-6 py-2 rounded-2xl font-bold <?= $tab == 'contacts' ? 'active' : 'text-gray-400 hover:text-pink-400' ?>">💬 ข้อความ</a>
                <a href="admin_manage_users.php" class="nav-tab px-6 py-2 rounded-2xl font-bold <?= $tab == 'users' ? 'active' : 'text-gray-400 hover:text-pink-400' ?>">👥 สมาชิก</a>
            </nav>
            <a href="index.php" class="text-xs font-black uppercase tracking-widest text-gray-400 hover:text-pink-400 transition-all">กลับหน้าเว็บ 🏠</a>
        </div>
    </header>

    <div class="container mx-auto px-6">
        <div class="neo-card p-8 shadow-2xl shadow-pink-100/50">
            <h2 class="text-2xl font-black text-gray-700 mb-8 border-l-8 border-pink-400 pl-4 uppercase tracking-tight">
                <?php 
                    if($tab === 'users') echo "Member Management";
                    elseif($tab === 'payments') echo "Order Verification (Pending Only)";
                    elseif($tab === 'contacts') echo "Customer Messages";
                    else echo "Stock Management";
                ?>
            </h2>

            <div class="overflow-x-auto text-sm">
                <table class="w-full text-left">
                    <thead class="text-[10px] uppercase text-gray-400 font-black tracking-widest border-b-2 border-gray-50">
                        <tr>
                            <th class="pb-4 pl-4">ID</th>
                            <?php if ($tab === 'payments'): ?>
                                <th class="pb-4">ลูกค้า</th>
                                <th class="pb-4">ยอดชำระ</th>
                                <th class="pb-4">สถานะ</th>
                            <?php elseif ($tab === 'users'): ?>
                                <th class="pb-4">Username</th>
                                <th class="pb-4">Role</th>
                                <th class="pb-4">วันที่สมัคร</th>
                            <?php elseif ($tab === 'contacts'): ?>
                                <th class="pb-4">ชื่อผู้ติดต่อ</th>
                                <th class="pb-4">หัวข้อ</th>
                            <?php else: ?>
                                <th class="pb-4">สินค้า</th>
                                <th class="pb-4 text-right">ราคา</th>
                            <?php endif; ?>
                            <th class="pb-4 text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if ($data_result->num_rows > 0): while($row = $data_result->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50/50 transition-all">
                            <td class="py-6 pl-4 font-bold text-gray-300 italic">#<?= $row['id'] ?></td>
                            
                            <?php if ($tab === 'payments'): ?>
                                <td class="py-6 font-bold text-gray-600"><?= htmlspecialchars($row['fullname'] ?? 'Guest') ?></td>
                                <td class="py-6 font-black text-pink-400 italic">฿<?= number_format($row['total_price'] ?? 0, 2) ?></td>
                                <td class="py-6">
                                    <?php 
                                        // กำหนดสีตามสถานะ
                                        $status = $row['status'];
                                        $colorClass = "bg-gray-100 text-gray-500"; // สีพื้นฐาน
                                        
                                        if ($status === 'pending') {
                                            $colorClass = "bg-orange-100 text-orange-600";
                                        } elseif ($status === 'paid' || $status === 'success') {
                                            $colorClass = "bg-green-100 text-green-600";
                                        } elseif ($status === 'failed' || $status === 'rejected') {
                                            $colorClass = "bg-red-100 text-red-600"; 
                                        }
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase <?= $colorClass ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                                                        <?php elseif ($tab === 'users'): ?>
                                <td class="py-6 font-bold text-gray-600"><?= htmlspecialchars($row['username']) ?></td>
                                <td class="py-6 uppercase text-[10px] font-black"><?= $row['role'] ?></td>
                                <td class="py-6 text-gray-400"><?= $row['created_at'] ?></td>
                            <?php elseif ($tab === 'contacts'): ?>
                                <td class="py-6 font-bold text-gray-600"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="py-6 text-gray-500"><?= htmlspecialchars($row['subject']) ?></td>
                            <?php else: ?>
                                <td class="py-6 font-bold text-gray-600"><?= htmlspecialchars($row['title']) ?></td>
                                <td class="py-6 text-right font-black text-blue-400 italic text-base">฿<?= number_format($row['price'], 2) ?></td>
                            <?php endif; ?>

                            <td class="py-6 text-center">
                                <div class="flex justify-center gap-2">
                                    <?php if ($tab === 'payments'): ?>
                                        <button onclick="updateStatus(<?= $row['id'] ?>, 'paid')" class="toy-btn bg-[#BFF6C3] text-green-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase">อนุมัติ ✅</button>
                                        <button onclick="updateStatus(<?= $row['id'] ?>, 'failed')" class="toy-btn bg-red-50 text-red-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase">ปฏิเสธ ❌</button>
                                    <?php elseif ($tab === 'users'): ?>
                                        <button onclick="deleteAction(<?= $row['id'] ?>, 'user')" class="toy-btn text-red-300 hover:text-red-500 font-black text-[10px] uppercase underline">ลบสมาชิก</button>
                                    <?php elseif ($tab === 'contacts'): ?>
                                        <a href="admin_manage_contacts.php" class="text-pink-400 font-black text-[10px] uppercase">ดูข้อความ</a>
                                    <?php else: ?>
                                        <a href="admin_manage_game.php?id=<?= $row['id'] ?>" class="text-gray-300 hover:text-pink-400 font-black text-[10px] uppercase">แก้ไขข้อมูล</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="10" class="py-20 text-center text-gray-300 italic font-bold">ไม่มีข้อมูลใหม่ในส่วนนี้ 💨</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
    function updateStatus(orderId, status) {
        Swal.fire({
            title: status === 'paid' ? 'ยืนยันการอนุมัติ?' : 'ปฏิเสธรายการนี้?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FFB4B4',
            borderRadius: '2.5rem',
            confirmButtonText: 'ยืนยัน',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_update_order.php?id=${orderId}&status=${status}`;
            }
        });
    }

    function deleteAction(id, type) {
        Swal.fire({
            title: 'แน่ใจนะว่าจะลบ?',
            text: "ข้อมูลจะหายไปถาวรเลยนะ!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#ff6b6b',
            borderRadius: '2.5rem',
            confirmButtonText: 'ลบทิ้งเลย!',
            cancelButtonText: 'เก็บไว้ก่อน'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_manage_users.php?delete_id=${id}`;
            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status_updated') === 'success') {
        Swal.fire({
            title: 'ดำเนินการเรียบร้อยแล้ว! ✨',
            text: 'รายการที่จัดการแล้วจะหายไปจากหน้านี้',
            icon: 'success',
            showConfirmButton: false,
            timer: 2000,
            borderRadius: '2.5rem'
        });
        window.history.replaceState({}, document.title, window.location.pathname + "?tab=payments");
    }
    </script>
</body>
</html>