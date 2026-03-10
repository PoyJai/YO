<?php
session_start();
include('server.php'); 

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

if (isset($_POST['login_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
        header("location: login.php");
        exit;
    }

    // แก้ไข SQL: เพิ่มการดึงค่า role
    $sql = "SELECT username, password, role FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql); 

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            // ✅ เก็บค่า role ลงใน Session
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 
            
            header("location: index.php");
            exit;
        } else {
            $_SESSION['error'] = "รหัสผ่านไม่ถูกต้อง";
            header("location: login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "ไม่พบชื่อผู้ใช้งาน";
        header("location: login.php");
        exit;
    }
}
?>