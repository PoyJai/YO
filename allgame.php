<?php
session_start();
require_once 'db_config.php'; 

// 1. Logout Logic
if (isset($_GET['logout'])) {
    session_destroy();
    header('location: index.php'); 
    exit;
}

// 2. Auth Check
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$current_username = $is_logged_in ? htmlspecialchars($_SESSION["username"]) : "Guest"; 

// 3. Pagination Logic
$games_per_page = 12;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

$total_games = 0;
if (isset($conn)) {
    $count_res = $conn->query("SELECT COUNT(*) AS total FROM games");
    $total_games = $count_res ? $count_res->fetch_assoc()['total'] : 0;
}

$total_pages = ceil($total_games / $games_per_page);
$offset = ($current_page - 1) * $games_per_page;

// 4. Fetch Games
$games = [];
if ($total_games > 0) {
    $sql = "SELECT id, title, genre, image_url, price FROM games LIMIT $games_per_page OFFSET $offset";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) { $games[] = $row; }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คลังของเล่นทั้งหมด - YoToy 🍭</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'toy-pink': '#FFB4B4',
                        'toy-blue': '#B4E4FF',
                        'toy-yellow': '#FDF7C3',
                        'toy-orange': '#FFDEB4',
                    }
                }
            }
        }
    </script>
    <style>
        /* แก้ไขส่วนที่ซ้อนกันตรงนี้ */
       body { 
            font-family: 'Kanit', sans-serif; 
            /* ปรับพื้นหลังให้มืดสนิท (Black Overlay 80%) เพื่อให้กันดั้มดูเท่แบบ Stealth */
            background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(5, 5, 5, 0.9)), 
                        url('https://images.fathomevents.com/image/upload/w_2000,dpr_2,f_auto,q_auto/v1711741871/Events/2024/1934/Gundam_1920x1080_website.jpg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: #ffffff;
        }

        .game-card { 
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border-radius: 2rem; 
            background: white; /* ให้ Card เป็นสีขาวตัดกับพื้นหลัง */
        }
        
        .game-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); 
        }

        #cart-items-list::-webkit-scrollbar { width: 5px; }
        #cart-items-list::-webkit-scrollbar-thumb { background: #FFB4B4; border-radius: 10px; }
    </style>
</head>
<body class="text-gray-700">

    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b-4 border-dashed border-toy-orange shadow-sm">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-3xl font-black flex items-center space-x-2">
                <span class="bg-toy-pink text-white px-3 py-1 rounded-2xl shadow-sm rotate-[-2deg]">Yo</span>
                <span class="text-toy-blue">Toy</span>
            </a>
            <div class="flex items-center space-x-6">
                <a href="index.php" class="font-bold hover:text-toy-pink transition">หน้าแรก</a>
                <button id="open-cart-btn" class="relative bg-white border-2 border-toy-blue p-2.5 rounded-2xl hover:bg-toy-blue group transition shadow-sm">
                    <svg class="w-6 h-6 text-toy-blue group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span id="cart-item-count" class="absolute -top-2 -right-2 bg-toy-pink text-white text-[10px] font-black rounded-full h-5 w-5 flex items-center justify-center border-2 border-white shadow-sm">0</span>
                </button>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-12">
        <div class="flex items-center justify-between mb-12 border-l-8 border-toy-pink pl-5">
            <div>
                <h1 class="text-4xl font-black text-gray-800 uppercase italic">All <span class="text-toy-pink">Toys</span></h1>
                <p class="text-gray-400 font-bold">เลือกเพื่อนใหม่ตัวที่ใช่ไปอยู่บ้านด้วยกันนะ!</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php foreach ($games as $game): 
                $img = !empty($game['image_url']) ? $game['image_url'] : 'https://placehold.co/400x400/FFE9E9/FFB4B4?text=Toy';
            ?>
                <div class="game-card border border-gray-100 p-5 shadow-sm flex flex-col">
                    <div class="overflow-hidden rounded-2xl mb-4 h-48 bg-gray-50">
                        <img src="<?= $img ?>" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                    <span class="text-[10px] font-black text-toy-pink bg-pink-50 px-3 py-1 rounded-full w-fit mb-2"><?= htmlspecialchars($game['genre']) ?></span>
                    <h3 class="font-black text-lg text-gray-700 line-clamp-1 mb-2"><?= htmlspecialchars($game['title']) ?></h3>
                    <div class="text-toy-pink font-black text-2xl mb-5 italic">฿<?= number_format($game['price'], 2) ?></div>
                    
                    <div class="flex gap-2 mt-auto">
                        <a href="game_detail.php?id=<?= $game['id'] ?>" class="flex-1 text-center py-2.5 bg-gray-50 rounded-xl text-xs font-bold hover:bg-gray-100 transition border border-gray-100">รายละเอียด</a>
                        <button 
                            onclick="addToCart({id: '<?= $game['id'] ?>', title: '<?= addslashes($game['title']) ?>', price: '<?= $game['price'] ?>', image: '<?= $img ?>'})"
                            class="px-5 py-2.5 bg-toy-yellow text-orange-500 rounded-xl font-black hover:bg-toy-orange hover:text-white transition active:scale-90 shadow-sm border-b-4 border-orange-200">
                            🛒
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="mt-20 flex justify-center space-x-3">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="allgame.php?page=<?= $i ?>" 
                   class="w-12 h-12 flex items-center justify-center rounded-2xl font-black transition shadow-sm border-2 <?= $i == $current_page ? 'bg-toy-pink text-white border-toy-pink rotate-3' : 'bg-white text-gray-400 border-gray-50 hover:border-toy-pink/30' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </main>

    <div id="cart-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[110] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md p-8 rounded-[3rem] shadow-2xl relative border-4 border-toy-blue">
            <button onclick="document.getElementById('cart-modal').classList.add('hidden')" class="absolute -top-4 -right-4 bg-white border-2 border-toy-blue text-toy-blue rounded-full p-2 shadow-lg hover:bg-toy-blue hover:text-white transition font-black">✕</button>
            <h2 class="text-2xl font-black text-center mb-8 italic uppercase text-gray-700">🛒 My <span class="text-toy-pink">Basket</span></h2>
            <div id="cart-items-list" class="space-y-4 max-h-[350px] overflow-y-auto pr-2 mb-6"></div>
            <div class="pt-6 border-t-4 border-dashed border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <span class="font-black text-gray-400">TOTAL:</span>
                    <span id="cart-total-amount" class="text-3xl font-black text-toy-pink italic underline decoration-toy-yellow decoration-4">฿0.00</span>
                </div>
                <button onclick="location.href='checkout.php'" id="checkout-btn" class="w-full py-4 bg-toy-blue text-white font-black text-xl rounded-2xl shadow-[0_6px_0_0_#8ECAE6] hover:translate-y-1 hover:shadow-none transition-all disabled:opacity-50 disabled:grayscale">ไปชำระเงิน ✨</button>
            </div>
        </div>
    </div>

<script>
    const CART_KEY = 'yotoy_cart_system';
    const getCart = () => JSON.parse(localStorage.getItem(CART_KEY) || '[]');
    const saveCart = (cart) => { localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateUI(); };

    function addToCart(product) {
        let cart = getCart();
        const existing = cart.find(item => item.id == product.id);
        if (existing) {
            existing.quantity = (existing.quantity || 1) + 1;
        } else {
            product.quantity = 1;
            cart.push(product);
        }
        saveCart(cart);
        
        Swal.fire({
            title: 'ใส่ตะกร้าแล้ว!',
            text: product.title,
            icon: 'success',
            timer: 1000,
            showConfirmButton: false,
            padding: '2rem',
            borderRadius: '2.5rem'
        });
    }

    window.updateQty = (id, delta) => {
        let cart = getCart();
        const item = cart.find(i => i.id == id);
        if (item) {
            item.quantity = (item.quantity || 1) + delta;
            if (item.quantity <= 0) cart = cart.filter(i => i.id != id);
            saveCart(cart);
        }
    };

    function updateUI() {
        const cart = getCart();
        const list = document.getElementById('cart-items-list');
        const countEl = document.getElementById('cart-item-count');
        const totalQty = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
        
        if (countEl) {
            countEl.textContent = totalQty;
            countEl.style.display = totalQty > 0 ? 'flex' : 'none';
        }

        if (list) {
            let total = 0;
            if (cart.length === 0) {
                list.innerHTML = `<div class="text-center py-10"><span class="text-4xl block mb-2">💨</span><p class="text-gray-300 font-black">ตะกร้าว่างเปล่าจ้า...</p></div>`;
            } else {
                list.innerHTML = '';
                cart.forEach((item) => {
                    const price = parseFloat(item.price);
                    const itemTotal = price * item.quantity;
                    total += itemTotal;
                    list.innerHTML += `
                        <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-3xl border border-gray-100 group transition-all">
                            <img src="${item.image}" class="w-16 h-16 object-cover rounded-xl border-2 border-white shadow-sm">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-black text-gray-700 text-sm truncate pr-4">${item.title}</h4>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-toy-pink font-black text-xs">฿${itemTotal.toLocaleString()}</span>
                                    <div class="flex items-center gap-2 bg-white rounded-xl px-2 py-1 border border-gray-100 shadow-sm">
                                        <button onclick="updateQty('${item.id}', -1)" class="w-6 h-6 flex items-center justify-center bg-gray-50 rounded-lg font-black text-xs hover:bg-toy-pink hover:text-white transition">-</button>
                                        <span class="font-black text-xs w-4 text-center">${item.quantity}</span>
                                        <button onclick="updateQty('${item.id}', 1)" class="w-6 h-6 flex items-center justify-center bg-gray-50 rounded-lg font-black text-xs hover:bg-toy-blue hover:text-white transition">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                });
            }
            document.getElementById('cart-total-amount').textContent = `฿${total.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
            document.getElementById('checkout-btn').disabled = cart.length === 0;
        }
    }

    document.getElementById('open-cart-btn').onclick = () => { updateUI(); document.getElementById('cart-modal').classList.remove('hidden'); };
    window.onclick = (e) => { if (e.target.id === 'cart-modal') e.target.classList.add('hidden'); };
    document.addEventListener('DOMContentLoaded', updateUI);
</script>
</body>
</html>