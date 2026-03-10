<?php
session_start();
require_once 'db_config.php'; // ใช้ไฟล์หลักที่เชื่อมต่อฐานข้อมูล 'toy'

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') { 
    header("location: index.php");
    exit; 
}

// 2. ดึงข้อมูลข้อความจากตาราง contacts (เรียงจากใหม่ไปเก่า)
$contacts = $conn->query("SELECT * FROM contacts ORDER BY id DESC");

if (!$contacts) {
    // กรณีที่ยังไม่ได้สร้างตาราง contacts ให้รัน SQL ที่เคยให้ไว้ก่อนหน้าครับ
    die("Error: ไม่พบข้อมูลข้อความ กรุณาตรวจสอบว่ามีตาราง 'contacts' ในฐานข้อมูล 'toy' หรือไม่");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Inbox - YoToy Admin 📩</title>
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
            background-image: radial-gradient(#FFDEB4 0.5px, transparent 0.5px);
            background-size: 20px 20px;
        }
        .cute-card { 
            background: white; 
            border-radius: 2.5rem; 
            border: 4px solid #f3f4f6;
            transition: all 0.3s ease;
        }
        .cute-card:hover {
            transform: translateY(-5px);
            border-color: #FFB4B4;
            box-shadow: 0 10px 25px -5px rgba(255, 180, 180, 0.3);
        }
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="p-4 md:p-10 text-gray-700">

    <div class="max-w-4xl mx-auto space-y-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <div class="flex items-center gap-4">
                <div class="text-5xl floating">📩</div>
                <div>
                    <h1 class="text-4xl font-black text-gray-800 italic uppercase">Customer <span class="text-toy-pink">Inbox</span></h1>
                    <p class="font-bold text-gray-400 text-sm">กล่องจดหมายจากคุณลูกค้าที่น่ารัก</p>
                </div>
            </div>
            <a href="admin.php" class="bg-white border-b-4 border-toy-blue text-toy-blue px-8 py-3 rounded-2xl font-black hover:bg-toy-blue hover:text-white transition-all active:border-b-0 active:translate-y-1 shadow-sm">
                🏠 กลับไปหน้า Admin
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6">
            <?php if ($contacts->num_rows > 0): ?>
                <?php while($row = $contacts->fetch_assoc()): ?>
                <div class="cute-card p-8 relative overflow-hidden">
                    <div class="absolute top-4 right-6 text-2xl opacity-20 italic font-black">#<?= $row['id'] ?></div>
                    
                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-12 h-12 bg-toy-pink/20 rounded-2xl flex items-center justify-center text-2xl">👤</div>
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <h3 class="font-black text-xl text-gray-700"><?= htmlspecialchars($row['name']) ?></h3>
                                <span class="text-[10px] font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full italic"><?= $row['created_at'] ?></span>
                            </div>
                            <div class="text-sm font-bold text-blue-400">📧 <?= htmlspecialchars($row['email']) ?></div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-5 rounded-[1.5rem] border border-gray-100 mb-4">
                        <div class="text-[10px] font-black text-toy-pink uppercase tracking-widest mb-2 flex items-center gap-2">
                            <span class="w-2 h-2 bg-toy-pink rounded-full"></span>
                            หัวข้อ: <?= htmlspecialchars($row['subject']) ?>
                        </div>
                        <p class="text-gray-600 leading-relaxed italic font-medium">
                            "<?= nl2br(htmlspecialchars($row['message'])) ?>"
                        </p>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="mailto:<?= $row['email'] ?>" class="text-xs font-black bg-toy-yellow text-orange-500 px-4 py-2 rounded-xl border-b-2 border-orange-200 hover:brightness-105 transition-all">
                            ตอบกลับเมลนี้ 🚀
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-20 bg-white rounded-[3rem] border-4 border-dashed border-gray-100">
                    <div class="text-6xl mb-4">💨</div>
                    <h3 class="font-black text-2xl text-gray-300">ยังไม่มีใครส่งจดหมายมาเลยจ้า...</h3>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <footer class="text-center mt-20 text-gray-300 text-sm font-bold">
        YoToy Shop Admin Panel - Customer Management System
    </footer>

</body>
</html>