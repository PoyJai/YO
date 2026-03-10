<?php
session_start();
require_once 'server.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    header("location: index.php");
    exit;
}

// ป้องกัน Error กรณีไม่มี session id (ถ้าคุณใช้ชื่ออื่นใน login ให้เปลี่ยนตรงนี้)
$current_admin_id = $_SESSION['id'] ?? 0;

// --- ส่วนประมวลผลการแก้ไข Role ---
if (isset($_POST['update_role'])) {
    $user_id = (int)$_POST['user_id'];
    $new_role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $new_role, $user_id);
        $stmt->execute();
        $msg = "อัปเดตสิทธิ์ของ User #$user_id เรียบร้อย!";
    }
}

// --- ส่วนประมวลผลการลบ User ---
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    // เช็คเพื่อไม่ให้ลบตัวเอง
    if ($delete_id != $current_admin_id) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();
            $msg = "ลบผู้ใช้เรียบร้อยแล้ว!";
        }
    } else {
        $error_msg = "คุณไม่สามารถลบ Account ที่กำลังใช้งานอยู่ได้!";
    }
}

// 2. ดึงข้อมูล User ทั้งหมด
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Database Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Permissions | StunShop Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {font-family: 'Mitr', sans-serif;
            background-image: url('https://gundam-official.com/media/2_FREEDOM_414b8262a7/2_FREEDOM_414b8262a7.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;}
        .neo-brutal { border: 4px solid #000; box-shadow: 8px 8px 0px #000; }
        .btn-action { border: 2px solid #000; box-shadow: 2px 2px 0px #000; transition: all 0.1s; cursor: pointer; }
        .btn-action:active { transform: translate(2px, 2px); box-shadow: 0px 0px 0px #000; }
        .swal-neo { border: 4px solid #000 !important; border-radius: 20px !important; box-shadow: 10px 10px 0px #000 !important; }
    </style>
</head>
<body class="p-4 md:p-10">
    <div class="max-w-5xl mx-auto bg-white neo-brutal p-6 md:p-8 rounded-3xl">
        
        <div class="flex justify-between items-center mb-8 border-b-4 border-black pb-4">
            <h1 class="text-3xl font-black italic uppercase">USER PERMISSIONS 🛡️</h1>
            <a href="admin.php" class="btn-action bg-yellow-300 px-6 py-2 font-black rounded-xl text-sm italic uppercase">← BACK</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black text-white text-xs uppercase font-black text-center">
                        <th class="p-4 border-2 border-black w-20">ID</th>
                        <th class="p-4 border-2 border-black text-left">USERNAME</th>
                        <th class="p-4 border-2 border-black w-40">ROLE</th>
                        <th class="p-4 border-2 border-black w-60">ACTION</th>
                    </tr>
                </thead>
                <tbody class="font-bold text-sm">
                    <?php while($user = $result->fetch_assoc()): ?>
                    <tr class="border-b-2 border-black hover:bg-gray-50 transition-colors">
                        <td class="p-4 border border-black text-center text-gray-400">#<?= $user['id'] ?></td>
                        <td class="p-4 border border-black">
                            <div class="flex flex-col">
                                <span class="text-lg uppercase font-black"><?= htmlspecialchars($user['username']) ?></span>
                                <span class="text-xs font-normal text-blue-500 italic"><?= htmlspecialchars($user['email']) ?></span>
                            </div>
                        </td>
                        <td class="p-4 border border-black text-center">
                            <form method="POST" class="flex justify-center items-center gap-2">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="role" class="border-2 border-black p-1 text-xs font-black rounded bg-white outline-none">
                                    <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>USER</option>
                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>ADMIN</option>
                                </select>
                                <button type="submit" name="update_role" class="btn-action bg-green-400 px-3 py-1 text-[10px] font-black uppercase">SAVE</button>
                            </form>
                        </td>
                        <td class="p-4 border border-black text-center">
                            <?php if($user['id'] != $current_admin_id): ?>
                                <button onclick="confirmDelete(<?= $user['id'] ?>)" class="text-red-500 hover:underline font-black italic uppercase text-xs">DELETE USER</button>
                            <?php else: ?>
                                <span class="bg-gray-900 text-white px-3 py-1 border-2 border-black text-[10px] uppercase italic">YOU (ADMIN)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'ลบผู้ใช้รายนี้?',
            text: "ข้อมูลจะหายไปถาวร ไม่สามารถกู้คืนได้",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#000',
            cancelButtonColor: '#ff4b4b',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก',
            customClass: { popup: 'swal-neo' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?delete_id=' + id;
            }
        })
    }

    // แสดงแจ้งเตือนเมื่อทำงานสำเร็จ
    <?php if(isset($msg)): ?>
    Swal.fire({ title: 'สำเร็จ!', text: '<?= $msg ?>', icon: 'success', confirmButtonColor: '#000', customClass: { popup: 'swal-neo' } });
    <?php endif; ?>

    <?php if(isset($error_msg)): ?>
    Swal.fire({ title: 'ผิดพลาด!', text: '<?= $error_msg ?>', icon: 'error', confirmButtonColor: '#000', customClass: { popup: 'swal-neo' } });
    <?php endif; ?>
    </script>
</body>
</html>