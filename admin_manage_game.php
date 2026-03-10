<?php
session_start();
require_once 'db_config.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    header("location: index.php");
    exit;
}

$id = $_GET['id'] ?? '';
// เตรียมค่าเริ่มต้นสำหรับกรณีเพิ่มสินค้าใหม่
$game = [
    'title' => '', 
    'genre' => '', 
    'price' => '0.00', 
    'image_url' => '', 
    'description' => '',
    'video_url' => '',
    'image_url_2' => '',
    'image_url_3' => ''
];

// 2. ดึงข้อมูลเดิมมาแสดงกรณีแก้ไข
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $game = $result->fetch_assoc();
    }
}

// 3. บันทึกข้อมูล (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    $image_url = $_POST['image_url'];
    $description = $_POST['description'];
    $video_url = $_POST['video_url'];
    $image_url_2 = $_POST['image_url_2'];
    $image_url_3 = $_POST['image_url_3'];

    if ($id) {
        $sql = "UPDATE games SET title=?, genre=?, price=?, image_url=?, description=?, video_url=?, image_url_2=?, image_url_3=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsssssi", $title, $genre, $price, $image_url, $description, $video_url, $image_url_2, $image_url_3, $id);
    } else {
        $sql = "INSERT INTO games (title, genre, price, image_url, description, video_url, image_url_2, image_url_3) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsssss", $title, $genre, $price, $image_url, $description, $video_url, $image_url_2, $image_url_3);
    }

    if ($stmt->execute()) {
        header("location: admin.php?tab=games&success=1");
        exit;
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Manage Toy | YoToy Admin ✨</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Mitr', sans-serif; background-color: #FFF9F9; }
        .toy-card { background: white; border-radius: 3rem; border: 4px solid #F3F4F6; }
        .toy-input { background: #F9FAFB; border: 2px solid #EEE; border-radius: 1.5rem; transition: 0.2s; }
        .toy-input:focus { border-color: #FFB4B4; outline: none; background: white; box-shadow: 0 0 0 4px rgba(255,180,180,0.2); }
    </style>
</head>
<body class="p-6">
    <div class="max-w-4xl mx-auto toy-card p-10 shadow-2xl shadow-pink-100">
        
        <div class="flex items-center justify-between mb-8 border-b-2 border-dashed border-pink-100 pb-6">
            <h1 class="text-3xl font-black text-gray-700">
                <?= $id ? 'แก้ไขสินค้า ✏️' : 'เพิ่มสินค้าใหม่ 🎁' ?>
            </h1>
            <a href="admin.php" class="text-gray-400 font-bold hover:text-pink-400 transition">&larr; กลับ</a>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-50 text-red-500 p-4 mb-6 rounded-2xl border-2 border-red-100 font-bold text-center">
                ⚠️ <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block font-bold text-gray-500 mb-2 ml-4">ชื่อสินค้า (Title)</label>
                <input type="text" name="title" value="<?= htmlspecialchars($game['title']) ?>" 
                       class="w-full toy-input p-4 font-bold text-xl" placeholder="ระบุชื่อของเล่น..." required>
            </div>

            <div>
                <label class="block font-bold text-gray-500 mb-2 ml-4">หมวดหมู่ (Genre)</label>
                <input type="text" name="genre" value="<?= htmlspecialchars($game['genre']) ?>" 
                       class="w-full toy-input p-4" placeholder="เช่น Blind Box, Figure" required>
            </div>

            <div>
                <label class="block font-bold text-gray-500 mb-2 ml-4">ราคา (Price)</label>
                <input type="number" step="0.01" name="price" value="<?= $game['price'] ?>" 
                       class="w-full toy-input p-4 font-bold text-pink-400" required>
            </div>

            <div class="md:col-span-2">
                <label class="block font-bold text-gray-500 mb-2 ml-4">รายละเอียด (Description)</label>
                <textarea name="description" rows="3" 
                          class="w-full toy-input p-4"><?= htmlspecialchars($game['description']) ?></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block font-bold text-blue-400 mb-2 ml-4">URL รูปหลัก (Image Main)</label>
                <input type="text" name="image_url" value="<?= htmlspecialchars($game['image_url']) ?>" 
                       class="w-full toy-input p-4 text-sm" placeholder="https://..." required>
            </div>

            <div>
                <label class="block font-bold text-gray-400 mb-2 ml-4">รูปที่ 2</label>
                <input type="text" name="image_url_2" value="<?= htmlspecialchars($game['image_url_2'] ?? '') ?>" 
                       class="w-full toy-input p-4 text-sm" placeholder="URL รูปที่ 2">
            </div>

            <div>
                <label class="block font-bold text-gray-400 mb-2 ml-4">รูปที่ 3</label>
                <input type="text" name="image_url_3" value="<?= htmlspecialchars($game['image_url_3'] ?? '') ?>" 
                       class="w-full toy-input p-4 text-sm" placeholder="URL รูปที่ 3">
            </div>

            <div class="md:col-span-2">
                <label class="block font-bold text-red-400 mb-2 ml-4">วิดีโอ (YouTube Embed URL)</label>
                <input type="text" name="video_url" value="<?= htmlspecialchars($game['video_url'] ?? '') ?>" 
                       class="w-full toy-input p-4 text-sm" placeholder="https://youtube.com/embed/...">
            </div>

            <div class="md:col-span-2 pt-6 flex gap-4">
                <button type="submit" 
                        class="flex-1 bg-toy-pink bg-[#FFB4B4] text-white py-5 rounded-3xl font-black text-xl shadow-lg shadow-pink-200 hover:scale-[1.02] active:scale-95 transition-all">
                    บันทึกข้อมูลสินค้า 💾
                </button>
            </div>
        </form>
    </div>
</body>
</html>