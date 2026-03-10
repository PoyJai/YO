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
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YoToy - มากกว่าของเล่น คือความทรงจำสุดคิวท์ 🧸</title>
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
            background-image: url('https://gundam-official.com/media/2_FREEDOM_414b8262a7/2_FREEDOM_414b8262a7.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating {
            0%, 100% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
        }
        .passion-card {
            background: white;
            border-radius: 3rem;
            border: 4px solid #f3f4f6;
            transition: all 0.3s ease;
        }
        .passion-card:hover {
            transform: translateY(-10px);
            border-color: #FFB4B4;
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
                <a href="index.php" class="text-toy-pink">หน้าแรก</a>
                <a href="allgame.php" class="hover:text-toy-blue transition">ร้านค้า</a>
                <a href="contact.php" class="hover:text-toy-blue transition">ติดต่อเรา</a>
                
                <?php if ($is_logged_in && $current_role === 'admin'): ?>
                    <a href="admin.php" class="bg-toy-yellow text-orange-500 px-4 py-1 rounded-xl border-2 border-toy-orange font-bold">🛠️ หลังร้าน</a>
                <?php endif; ?>

                <div id="auth-status-container">
                    <?php if ($is_logged_in): ?>
                        <div class="flex items-center space-x-3 bg-toy-pink/10 px-4 py-1.5 rounded-2xl border border-toy-pink/30">
                            <span class="text-sm font-bold text-gray-600"><?= $current_username ?> 🎠</span>
                            <a href="index.php?logout=1" class="text-xs bg-white text-red-400 px-3 py-1 rounded-xl shadow-sm hover:bg-red-500 hover:text-white transition-all font-bold">ออก</a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="px-7 py-2.5 bg-toy-pink text-white border-b-4 border-pink-400 rounded-2xl font-bold hover:brightness-105 active:border-b-0 active:translate-y-1 transition-all shadow-md">เข้าสู่ระบบ 🎈</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="container mx-auto px-6 py-20 text-center relative overflow-hidden">
            <div class="floating inline-block bg-toy-yellow text-orange-500 px-6 py-2 rounded-full font-black text-sm border-2 border-orange-200 mb-8 shadow-sm">
                WELCOME TO YOTOY WORLD ✨
            </div>
            <h1 class="text-6xl md:text-8xl font-black text-gray-800 mb-8 leading-tight">
                เติมเต็ม <span class="text-toy-pink underline decoration-8 decoration-toy-yellow">ความสุข</span> <br>
                ด้วยของเล่น <span class="text-toy-blue">สุดพรีเมียม</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-400 max-w-3xl mx-auto font-medium mb-12">
                เพราะเราเชื่อว่า "ของเล่น" ไม่ได้มีไว้แค่แก้เหงา แต่คือเพื่อนร่วมทางที่เก็บรักษาความทรงจำในวัยเด็กของคุณเอาไว้ตลอดกาล 🧸🌟
            </p>
            <div class="flex justify-center gap-4">
                <a href="allgame.php" class="px-10 py-5 bg-toy-blue text-white rounded-[2rem] font-black text-xl shadow-[0_8px_0_0_#8ECAE6] hover:translate-y-1 hover:shadow-none transition-all">ไปช้อปกันเลย! 🚀</a>
                <a href="#passion" class="px-10 py-5 bg-white border-4 border-toy-pink text-toy-pink rounded-[2rem] font-black text-xl hover:bg-toy-pink hover:text-white transition-all">รู้จักเรามากขึ้น 💖</a>
            </div>
        </section>

        <section id="passion" class="bg-white py-24 border-y-8 border-dashed border-toy-orange/20">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-black text-gray-800 italic uppercase">Our <span class="text-toy-pink">Passion</span> 🌈</h2>
                    <p class="text-gray-400 font-bold mt-2">สิ่งที่ทำให้เราตั้งใจส่งต่อรอยยิ้มผ่านของสะสม</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="passion-card p-10 text-center">
                        <div class="text-6xl mb-6">💖</div>
                        <h3 class="text-2xl font-black mb-4">คัดสรรด้วยหัวใจ</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">สินค้าทุกชิ้นที่ร้าน YoToy เราคัดเลือกเหมือนซื้อให้ตัวเอง มั่นใจได้ในความคิวท์และคุณภาพระดับ 5 ดาว</p>
                    </div>
                    <div class="passion-card p-10 text-center bg-toy-blue/10 border-toy-blue/30">
                        <div class="text-6xl mb-6">🚀</div>
                        <h3 class="text-2xl font-black mb-4">ส่งไวหายห่วง</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">เพราะเรารู้ว่าการรอคอยมันทรมาน! เราจึงแพ็คของอย่างดีและจัดส่งให้ไวที่สุด เพื่อให้น้องๆ ถึงมือคุณอย่างปลอดภัย</p>
                    </div>
                    <div class="passion-card p-10 text-center">
                        <div class="text-6xl mb-6">🎁</div>
                        <h3 class="text-2xl font-black mb-4">มากกว่าแค่การขาย</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">เราอยากสร้าง Community ของคนรักของสะสม ทุกออเดอร์จากเราจึงแฝงไปด้วยความปรารถนาดีและของแถมสุดเซอร์ไพรส์</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="container mx-auto px-6 py-24">
            <div class="bg-toy-pink/20 rounded-[4rem] p-12 md:p-20 flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-800 mb-6 italic">
                        ทำไมต้อง <span class="text-white drop-shadow-md bg-toy-pink px-4 py-1 rounded-2xl">YoToy</span> ?
                    </h2>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3 font-bold text-lg text-gray-600">
                            <span class="text-2xl">✅</span> สินค้าลิขสิทธิ์แท้ 100%
                        </li>
                        <li class="flex items-center gap-3 font-bold text-lg text-gray-600">
                            <span class="text-2xl">✅</span> บริการห่อของขวัญฟรี (เมื่อสั่งครบ 500.-)
                        </li>
                        <li class="flex items-center gap-3 font-bold text-lg text-gray-600">
                            <span class="text-2xl">✅</span> สะสมแต้มแลกรับส่วนลดและของแถม
                        </li>
                    </ul>
                </div>
                <div class="md:w-1/2 grid grid-cols-2 gap-6 w-full">
                    <div class="bg-white p-8 rounded-3xl text-center shadow-sm">
                        <div class="text-4xl font-black text-toy-blue mb-1">5,000+</div>
                        <div class="text-sm font-bold text-gray-400 uppercase">ออเดอร์ที่ส่งแล้ว</div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl text-center shadow-sm">
                        <div class="text-4xl font-black text-toy-pink mb-1">98%</div>
                        <div class="text-sm font-bold text-gray-400 uppercase">ลูกค้าพึงพอใจ</div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl text-center shadow-sm">
                        <div class="text-4xl font-black text-toy-orange mb-1">100+</div>
                        <div class="text-sm font-bold text-gray-400 uppercase">แบรนด์ชั้นนำ</div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl text-center shadow-sm border-4 border-toy-yellow">
                        <div class="text-4xl font-black text-yellow-500 mb-1">24/7</div>
                        <div class="text-sm font-bold text-gray-400 uppercase">Support ทีมแอดมิน</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t-4 border-dashed border-gray-100 py-12 text-center">
        <div class="container mx-auto px-6">
            <p class="font-black text-gray-300 italic text-xl mb-4">YoToy - Toy Store with Heart 💖</p>
            <p class="text-gray-400 text-sm font-bold">© 2026 YoToy Workshop. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>