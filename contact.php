<?php
session_start();
require_once 'db_config.php'; 

// 1. ระบบ Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('location: index.php');
    exit;
}

// 2. ตรวจสอบการ Login
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$current_username = $is_logged_in ? htmlspecialchars($_SESSION["username"]) : "Guest"; 
$current_role = isset($_SESSION["role"]) ? $_SESSION["role"] : "user";

// 3. ดึงรูปภาพจากโฟลเดอร์ Admin
$admin_folder = 'Admin/';
$images = glob($admin_folder . "*.{jpg,jpeg,png,webp,JPG,PNG}", GLOB_BRACE);

// ข้อมูลรายชื่อสมาชิก (อิงจากชุดเดิม)
$team_data = [
    ["name" => "ธีรวัฒน์ วงษ์ประดิษฐ์", "role" => "Founder / CEO", "color" => "toy-pink"],
    ["name" => "พีนภัช เทศใจ", "role" => "Customer Support", "color" => "toy-blue"],
    ["name" => "วิสิทธิศักดิ์ เพ็งสูงเนิน", "role" => "Game Expert", "color" => "toy-yellow"],
    ["name" => "มงคล ปิ่นพงษ์", "role" => "Payment Admin", "color" => "toy-orange"],
    ["name" => "กฤต สมบุญโภชน์", "role" => "Technical Support", "color" => "toy-pink"]
];

// 4. ประมวลผลฟอร์ม (บันทึกลง DB เพื่อให้ขึ้นหน้า Admin)
$status_msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contacts (name, email, subject, message, created_at) 
            VALUES ('$name', '$email', '$subject', '$message', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        $status_msg = "ส่งข้อความสำเร็จ! ทีมงานได้รับเรื่องแล้วนะ 🎈";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ทีมงานและติดต่อเรา - YoToy 🧸</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'toy-pink': '#FFB4B4',
                        'toy-blue': '#B4E4FF',
                        'toy-yellow': '#FDF7C3',
                        'toy-orange': '#FFDEB4',
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Mitr', sans-serif;
            background-color: #FFFDF9;
            background-image: radial-gradient(#FFDEB4 0.6px, transparent 0.6px);
            background-size: 30px 30px;
        }
        .passion-card {
            background: white;
            border-radius: 3rem;
            border: 4px solid #f3f4f6;
            transition: all 0.3s ease;
            box-shadow: 8px 8px 0px #FDF7C3;
        }
        .passion-card:hover {
            transform: translateY(-5px);
            border-color: #FFB4B4;
            box-shadow: 12px 12px 0px #B4E4FF;
        }
        .input-toy {
            background: #F9FAFB;
            border: 3px solid #f3f4f6;
            border-radius: 1.5rem;
            padding: 1rem 1.5rem;
            transition: all 0.2s;
            outline: none;
        }
        .input-toy:focus {
            border-color: #B4E4FF;
            background: white;
        }
    </style>
</head>
<body class="text-gray-700">

    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b-4 border-dashed border-toy-orange shadow-sm">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-3xl font-black">
                <a href="index.php" class="flex items-center space-x-2">
                    <span class="bg-toy-pink text-white px-4 py-1 rounded-2xl shadow-md rotate-[-3deg]">Yo</span>
                    <span class="text-toy-blue drop-shadow-md">Toy</span>
                </a>
            </div>
            <div class="hidden md:flex space-x-8 text-lg font-semibold items-center">
                <a href="index.php" class="hover:text-toy-pink transition">หน้าแรก</a>
                <a href="allgame.php" class="hover:text-toy-blue transition">ร้านค้า</a>
                <a href="contact.php" class="text-toy-pink font-black underline decoration-4 underline-offset-8">ติดต่อเรา</a>
                
                <?php if ($is_logged_in && $current_role === 'admin'): ?>
                    <a href="admin.php" class="bg-toy-yellow text-orange-500 px-4 py-1 rounded-xl border-2 border-toy-orange font-bold">🛠️ หลังร้าน</a>
                <?php endif; ?>

                <?php if ($is_logged_in): ?>
                    <div class="flex items-center space-x-3 bg-toy-pink/10 px-4 py-1.5 rounded-2xl border border-toy-pink/30">
                        <span class="text-sm font-bold text-gray-600"><?= $current_username ?> 🎠</span>
                        <a href="?logout=1" class="text-xs bg-white text-red-400 px-3 py-1 rounded-xl shadow-sm hover:bg-red-500 hover:text-white transition-all font-bold">ออก</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="px-7 py-2.5 bg-toy-pink text-white border-b-4 border-pink-400 rounded-2xl font-bold shadow-md hover:brightness-105 active:translate-y-1 transition-all">เข้าสู่ระบบ 🎈</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-16">
        
        <div class="text-center mb-16">
            <div class="inline-block bg-toy-blue/20 text-toy-blue px-6 py-2 rounded-full font-black text-sm border-2 border-toy-blue/30 mb-4">
                OUR SPECIALISTS ✨
            </div>
            <h2 class="text-5xl font-black text-gray-800 mb-4">ทำความรู้จัก <span class="text-toy-pink">ทีมงาน</span> ของเรา</h2>
            <p class="text-gray-400 font-bold">พวกเราพร้อมส่งต่อความสุขให้ถึงมือคุณ</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-24">
            <?php 
            foreach ($team_data as $index => $staff): 
                $img_path = isset($images[$index]) ? $images[$index] : 'https://via.placeholder.com/300';
            ?>
            <div class="text-center group">
                <div class="passion-card p-2 mb-4 overflow-hidden">
                    <div class="rounded-[2.5rem] overflow-hidden aspect-square">
                        <img src="<?= $img_path ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="team">
                    </div>
                </div>
                <h4 class="text-lg font-black text-gray-700 leading-tight"><?= $staff['name'] ?></h4>
                <p class="text-xs font-bold text-toy-pink uppercase tracking-widest mt-1"><?= $staff['role'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="max-w-5xl mx-auto">
            <div class="passion-card p-8 md:p-12 flex flex-col md:flex-row gap-12 items-center bg-white border-none shadow-xl">
                <div class="md:w-2/5">
                    <h2 class="text-4xl font-black text-gray-800 mb-6 italic leading-tight">
                        ส่งข้อความหา <br><span class="text-toy-pink">Admin</span> ได้เลย! 🚀
                    </h2>
                    <p class="text-gray-400 font-bold mb-8">มีปัญหาเรื่องการสั่งซื้อ แจ้งเคลม หรือสอบถามข้อมูลเพิ่มเติม ทีมงาน VCNC ยินดีให้บริการครับ</p>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 bg-toy-yellow flex items-center justify-center rounded-2xl text-2xl shadow-sm">📍</span>
                            <span class="font-bold text-gray-600">VCNC Nakhon Sawan</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 bg-toy-blue flex items-center justify-center rounded-2xl text-2xl shadow-sm">📧</span>
                            <span class="font-bold text-gray-600">contact@yotoy.com</span>
                        </div>
                    </div>
                </div>

                <div class="md:w-3/5 w-full">
                    <?php if ($status_msg): ?>
                        <div class="bg-green-100 border-2 border-green-500 text-green-700 p-4 rounded-2xl mb-6 font-bold flex items-center gap-2">
                            ✅ <?= $status_msg ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" class="grid grid-cols-1 gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="name" placeholder="ชื่อเล่นของคุณ" class="input-toy" required>
                            <input type="email" name="email" placeholder="อีเมลติดต่อกลับ" class="input-toy" required>
                        </div>
                        <input type="text" name="subject" placeholder="หัวข้อที่จะติดต่อ" class="input-toy" required>
                        <textarea name="message" rows="4" placeholder="พิมพ์ข้อความที่นี่..." class="input-toy" required></textarea>
                        
                        <button type="submit" class="mt-4 px-10 py-5 bg-toy-pink text-white rounded-[2rem] font-black text-xl border-b-8 border-pink-400 hover:border-b-4 hover:translate-y-1 transition-all shadow-lg active:border-b-0 active:translate-y-2">
                            ส่งข้อความเลย! 🎈
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-20 bg-white border-t-4 border-dashed border-gray-100 py-12 text-center">
        <p class="font-black text-gray-300 italic text-xl mb-4">YoToy - Toy Store with Heart 💖</p>
        <p class="text-gray-400 text-sm font-bold">© 2026 YoToy Workshop. All rights reserved.</p>
    </footer>

</body>
</html>